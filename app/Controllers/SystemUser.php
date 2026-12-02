<?php

/**
 * Administration des utilisateurs AHAMR / STEFI.
 *
 * Liste : numéro, province, commune, nom, contact, profil, état et actions.
 * Les champs matricule, zone et colline restent en base sans être affichés.
 * Les méthodes de création / modification / suppression sont conservées.
 */
namespace App\Controllers;

use App\Controllers\BaseController;

class SystemUser extends BaseController
{
    public function index()
    {
        $profil    = $this->model->datatable('SELECT `ID_PROFIL`,`PRO_DESCR` FROM `rh_profil` WHERE 1 ORDER BY `PRO_DESCR`');
        $provinces = $this->model->getList('provinces', [], 'PROVINCE_NAME', 'ASC');

        $data = [
            'profil'    => $profil,
            'provinces' => $provinces,
        ];
        return view('SystemUserView', $data);
    }

    /**
     * Récupérer les communes par province (AJAX)
     */
    public function getCommunesByProvince()
    {
        $provinceId = $this->request->getPost('province_id');

        if (! $provinceId) {
            return $this->response->setJSON([]);
        }

        $communes = $this->model->getList('communes', ['PROVINCE_ID' => $provinceId]);
        return $this->response->setJSON($communes);
    }

    /**
     * Liste des utilisateurs pour DataTables en mode serverSide.
     *
     * Le navigateur envoie : draw, start, length, search[value] et order.
     * La réponse JSON contient 8 colonnes, dans cet ordre :
     * No, Province, Commune, Nom, Contact, Profil, État, Action.
     *
     * La recherche utilise le Query Builder de CodeIgniter pour échapper
     * correctement les valeurs saisies et éviter les injections SQL.
     */
    public function listeUser()
    {
        $post = $this->request->getPost();
        $post = is_array($post) ? $post : [];

        // Paramètres DataTables : pagination et protection des limites.
        $draw   = max(0, (int) ($post['draw'] ?? 0));
        $start  = max(0, (int) ($post['start'] ?? 0));
        $length = (int) ($post['length'] ?? 10);
        $length = $length === -1 ? 10000 : max(1, min($length, 10000));

        // DataTables transmet normalement search[value] comme tableau imbriqué.
        // Accepter également la clé plate pour faciliter les intégrations.
        $searchData = $post['search'] ?? null;
        $searchTerm = is_array($searchData)
            ? trim((string) ($searchData['value'] ?? ''))
            : trim((string) ($post['search[value]'] ?? ''));

        $db = \Config\Database::connect();

        /**
         * Construit une requête avec les mêmes jointures pour les comptages
         * et les résultats. Cela garantit la cohérence de la pagination.
         */
        $makeQuery = static function (string $term) use ($db) {
            $builder = $db->table('rh_users u')
                ->join('rh_profil rf', 'rf.ID_PROFIL = u.ID_PROFIL', 'left')
                ->join('provinces p', 'p.PROVINCE_ID = u.PROVINCE_ID', 'left')
                ->join('communes c', 'c.COMMUNE_ID = u.COMMUNE_ID', 'left');

            if ($term !== '') {
                $builder->groupStart()
                    ->like('p.PROVINCE_NAME', $term)
                    ->orLike('c.COMMUNE_NAME', $term)
                    ->orLike('u.NOM', $term)
                    ->orLike('u.PRENOM', $term)
                    ->orLike("CONCAT_WS(' ', u.NOM, u.PRENOM)", $term)
                    ->orLike('u.TEL', $term)
                    ->orLike('u.EMAIL', $term)
                    ->orLike('rf.PRO_DESCR', $term);

                // Recherche textuelle sur l'état (ex. "actif", "inactif").
                // On compare les libellés dans PHP, puis on filtre par code.
                $needle = mb_strtolower($term, 'UTF-8');
                $statusMatches = [];

                if (mb_strpos('actif', $needle) !== false) {
                    $statusMatches[] = 1;
                }
                if (mb_strpos('inactif', $needle) !== false) {
                    $statusMatches[] = 0;
                }
                if ($statusMatches !== []) {
                    $builder->orWhereIn('u.IS_ACTIVE', $statusMatches);
                }

                $builder->groupEnd();
            }

            return $builder;
        };

        // Comptages requis par DataTables pour afficher la bonne pagination.
        $recordsTotal = $makeQuery('')->countAllResults();
        $recordsFiltered = $searchTerm === ''
            ? $recordsTotal
            : $makeQuery($searchTerm)->countAllResults();

        // Seules les colonnes listées ici peuvent être utilisées pour le tri.
        $orderColumns = [
            null,              // 0 : No, calculé côté serveur
            'p.PROVINCE_NAME', // 1 : Province
            'c.COMMUNE_NAME',  // 2 : Commune
            'u.NOM',           // 3 : Nom
            'u.TEL',           // 4 : Contact
            'rf.PRO_DESCR',    // 5 : Profil
            'u.IS_ACTIVE',     // 6 : État
            null,              // 7 : Action
        ];

        $builder = $makeQuery($searchTerm)
            ->select('u.USER_ID, u.NOM, u.PRENOM, u.TEL, u.EMAIL, '
                . 'u.IS_ACTIVE, p.PROVINCE_NAME, c.COMMUNE_NAME, rf.PRO_DESCR');

        $orders = $post['order'] ?? [];
        $columnIndex = isset($orders[0]['column']) ? (int) $orders[0]['column'] : -1;
        $column = $orderColumns[$columnIndex] ?? null;

        if ($column !== null) {
            $direction = strtolower((string) ($orders[0]['dir'] ?? 'asc')) === 'desc'
                ? 'DESC'
                : 'ASC';
            $builder->orderBy($column, $direction);
        }

        $rows = $builder->orderBy('u.USER_ID', 'DESC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Génération des huit cellules HTML pour chaque utilisateur.
        $data = [];
        foreach ($rows as $index => $user) {
            $id = (int) $user->USER_ID;
            $active = (int) $user->IS_ACTIVE === 1;
            $phone = esc((string) ($user->TEL ?? ''));
            $email = esc((string) ($user->EMAIL ?? ''));
            $contact = $phone . ($email !== '' ? '<br>' . $email : '');

            $data[] = [
                $start + $index + 1,
                esc($user->PROVINCE_NAME ?? '-'),
                esc($user->COMMUNE_NAME ?? '-'),
                esc(trim(($user->NOM ?? '') . ' ' . ($user->PRENOM ?? ''))),
                $contact !== '' ? $contact : '-',
                esc($user->PRO_DESCR ?? '-'),
                $active
                    ? '<span class="badge bg-success">Actif</span>'
                    : '<span class="badge bg-danger">Inactif</span>',
                '<div class="btn-group">'
                    . '<button class="lodge-primary btn-sm dropdown-toggle" type="button" '
                    . 'data-bs-toggle="dropdown" aria-expanded="false">Action</button>'
                    . '<ul class="dropdown-menu">'
                    . '<li><a class="dropdown-item" href="#" onclick="editUser(' . $id . '); return false;">Modifier</a></li>'
                    . '<li><a class="dropdown-item" href="#" onclick="deleteUser(' . $id . '); return false;">Supprimer</a></li>'
                    . '<li><a class="dropdown-item" href="#" onclick="resetPassword(' . $id . '); return false;">Réinitialiser</a></li>'
                    . '<li><a class="dropdown-item" href="#" onclick="toggleUserStatus(' . $id . ',' . (int) $user->IS_ACTIVE . '); return false;">'
                    . ($active ? 'Désactiver' : 'Activer') . '</a></li>'
                    . '</ul></div>',
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => (int) $recordsTotal,
            'recordsFiltered' => (int) $recordsFiltered,
            'data'            => $data,
        ]);
    }

    /**
     * Récupérer un utilisateur pour modification
     */
    public function getUser($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->model->getOne('rh_users', ['USER_ID' => $id]);

        if ($data) {
            return $this->response->setJSON([
                'success' => true,
                'data'    => $data,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Utilisateur non trouvé',
        ]);
    }

    /**
     * Enregistrer un utilisateur (Ajout ou Modification)
     */
    public function addUser()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $rules = [
            'USER_ID'        => 'permit_empty|integer',
            'NOM'            => 'required|max_length[100]',
            'PRENOM'         => 'required|max_length[100]',
            'TEL'            => 'required|regex_match[/^[0-9]{8,15}$/]|is_unique[rh_users.TEL,USER_ID,{USER_ID}]',
            'DATE_NAISSANCE' => 'required|valid_date',
            'EMAIL'          => 'required|valid_email|is_unique[rh_users.EMAIL,USER_ID,{USER_ID}]',
            'ID_SEXE'        => 'required|integer',
            'ID_PROFIL'      => 'required|integer',
            'PROVINCE_ID'    => 'required|integer',
            'COMMUNE_ID'     => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $userId   = $this->request->getPost('USER_ID');
        $postData = $this->request->getPost();

        $data = [
            'NOM'            => $postData['NOM'],
            'PRENOM'         => $postData['PRENOM'],
            'TEL'            => $postData['TEL'],
            'DATE_NAISSANCE' => $postData['DATE_NAISSANCE'],
            'EMAIL'          => $postData['EMAIL'],
            'ID_SEXE'        => $postData['ID_SEXE'],
            'ID_PROFIL'      => $postData['ID_PROFIL'],
            'PROVINCE_ID'    => $postData['PROVINCE_ID'],
            'COMMUNE_ID'     => $postData['COMMUNE_ID'],
            'USERID'         => $this->session->get('userdata')['USER_ID'],
        ];

        if ($userId) {
            // Modification
            $data['DATE_MODIFICATION'] = date('Y-m-d H:i:s');
            $this->model->updateData('rh_users', ['USER_ID' => $userId], $data);
            $message = 'Utilisateur modifié avec succès';
        } else {
            // Ajout
            $year      = date('Y');
            $lastUser  = $this->model->getList('rh_users', [], 'USER_ID', 'DESC', 1);
            $lastId    = $lastUser ? intval(substr($lastUser[0]->MATRICULE, -4)) : 0;
            $matricule = $year . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

            $data['MATRICULE']       = $matricule;
            $data['PASSWORD']        = sha1('12345');
            $data['IS_ACTIVE']       = 1;
            $data['CREATE_PASSWORD'] = 1;
            $data['DATE_CREATION']   = date('Y-m-d H:i:s');

            $this->model->create('rh_users', $data);
            $message = 'Utilisateur ajouté avec succès';
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Vérifier si l'utilisateur existe
        $user = $this->model->getOne('rh_users', ['USER_ID' => $id]);
        if (! $user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Utilisateur non trouvé',
            ]);
        }

        $this->model->deleteData('rh_users', ['USER_ID' => $id]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Utilisateur supprimé avec succès',
        ]);
    }

    /**
     * Réinitialiser le mot de passe
     */
    public function resetPassword()
    {
        $userId = $this->request->getPost('user_id');

        if (! $userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID manquant']);
        }

        $newPassword = sha1('12345');
        $update      = $this->model->updateData('rh_users', ['USER_ID' => $userId], [
            'PASSWORD'        => $newPassword,
            'CREATE_PASSWORD' => 0,
        ]);

        if ($update) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Impossible de réinitialiser']);
        }
    }

    /**
     * Activer/Désactiver un utilisateur
     */
    public function toggleStatus()
    {
        $userId = $this->request->getPost('user_id');
        $action = $this->request->getPost('action');

        if (! $userId || $action == "") {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Données manquantes']);
        }

        $newStatus = ($action == 0) ? 1 : 0;
        $update    = $this->model->updateData('rh_users', ['USER_ID' => $userId], ['IS_ACTIVE' => $newStatus]);

        if ($update) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Échec de la mise à jour']);
        }
    }
}
