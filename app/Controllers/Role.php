<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Role extends BaseController
{
    public function index()
    {
        return view('RoleView');
    }

    /**
     * Liste des rôles pour DataTable
     */
    public function listeRole()
    {
        $var_search = ! empty($_POST['search']['value']) ? $_POST['search']['value'] : null;
        $var_search = str_replace("'", "\'", $var_search);

        $query_principal = "SELECT `ID_ROLE`, `DESCR_ROLE`, `ROUTE` FROM `rh_role` WHERE 1";

        $limit = 'LIMIT 0,1000';
        if ($_POST['length'] != -1) {
            $limit = 'LIMIT ' . $_POST["start"] . ',' . $_POST["length"];
        }

        $order_by     = ' ORDER BY ID_ROLE DESC';
        $order_column = ['ID_ROLE', 'DESCR_ROLE', 'ROUTE', 'ID_ROLE'];

        if (isset($_POST['order']) && isset($_POST['order']['0'])) {
            if ($_POST['order']['0']['column'] != 0) {
                $order_by = ' ORDER BY ' . $order_column[$_POST['order']['0']['column']] . ' ' . $_POST['order']['0']['dir'];
            }
        }

        $search = ! empty($_POST['search']['value']) ? (" AND (DESCR_ROLE LIKE '%$var_search%' OR ROUTE LIKE '%$var_search%')") : '';

        $query_secondaire = $query_principal . $search . $order_by . ' ' . $limit;
        $query_filter     = $query_principal . $search;

        $fetch_data = $this->model->datatable($query_secondaire);

        $data = [];
        $i    = $_POST['start'] + 1;
        foreach ($fetch_data as $row) {
            $sub_array   = [];
            $sub_array[] = $i++;
            $sub_array[] = $row->DESCR_ROLE;
            $sub_array[] = $row->ROUTE;
            $sub_array[] = '
                <div class="btn-group">
                    <button class="lodge-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Action
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="#" onclick="editRole(' . $row->ID_ROLE . ')"> <i class="bi bi-pencil"></i> Modifier</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="deleteRole(' . $row->ID_ROLE . ')"> <i class="bi bi-trash"></i> Supprimer</a>
                        </li>
                    </ul>
                </div>


            ';
            $data[] = $sub_array;
        }

        $output = [
            "draw"            => intval($_POST['draw']),
            "recordsTotal"    => $this->model->all_data($query_principal),
            "recordsFiltered" => $this->model->all_data($query_filter),
            "data"            => $data,
        ];
        return $this->response->setJSON($output);
    }

    /**
     * Enregistrer un rôle (Ajout ou Modification)
     */
    public function saveRole()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $rules = [
            'DESCR_ROLE' => 'required|min_length[2]|max_length[100]',
            'ROUTE'      => 'required|min_length[2]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $postData = $this->request->getPost();
        $id       = $postData['ID_ROLE'] ?? null;

        $data = [
            'DESCR_ROLE' => trim($postData['DESCR_ROLE']),
            'ROUTE'      => trim($postData['ROUTE']),
        ];

        // Vérifier l'unicité du rôle
        $existing = $this->model->getOne('rh_role', ['DESCR_ROLE' => $data['DESCR_ROLE']]);
        if ($existing && ($id != $existing['ID_ROLE'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ce rôle existe déjà',
                'errors'  => ['DESCR_ROLE' => 'Ce rôle existe déjà'],
            ]);
        }

        if ($id) {
            // Modification
            $this->model->updateData('rh_role', ['ID_ROLE' => $id], $data);
            $message = 'Rôle modifié avec succès';
        } else {
            // Ajout
            $this->model->create('rh_role', $data);
            $message = 'Rôle ajouté avec succès';
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $message,
        ]);
    }

    /**
     * Récupérer un rôle pour modification
     */
    public function getRole($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->model->getOne('rh_role', ['ID_ROLE' => $id]);

        if ($data) {
            return $this->response->setJSON([
                'success' => true,
                'data'    => $data,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Rôle non trouvé',
        ]);
    }

    /**
     * Supprimer un rôle
     */
    public function deleteRole($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        // Vérifier si le rôle est utilisé par des utilisateurs
        $used = $this->model->getOne('rh_users', ['ID_ROLE' => $id]);
        if ($used) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ce rôle est utilisé par des utilisateurs et ne peut pas être supprimé',
            ]);
        }

        $this->model->deleteData('rh_role', ['ID_ROLE' => $id]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Rôle supprimé avec succès',
        ]);
    }
}
