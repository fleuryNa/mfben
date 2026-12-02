<?php echo view('includes/head'); ?>
<?php echo view('includes/sidebar'); ?>

<!--begin::App Main-->
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Utilisateurs</h3>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="lodge-primary float-end" onclick="openAddModal()">
                         Nouveau
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <!--
                                Champ de recherche indépendant de la barre générée par DataTables.
                                Il évite les problèmes de recouvrement ou de focus du champ standard.
                                La recherche SQL reste exécutée dans SystemUser::listeUser().
                            -->
                            <div class="ahamr-user-search mb-3">
                                <label for="userTableSearch" class="form-label mb-0">Rechercher :</label>
                                <input
                                    type="search"
                                    id="userTableSearch"
                                    class="form-control"
                                    placeholder="Province, commune, nom, contact, profil..."
                                    autocomplete="off"
                                    aria-label="Rechercher un utilisateur"
                                >
                            </div>

                            <div>
                                <!--
                                    Liste des utilisateurs : ordre des 8 colonnes.
                                    IMPORTANT : maintenir cet ordre identique à celui du
                                    tableau JSON produit par SystemUser::listeUser().
                                    Le défilement horizontal est géré par DataTables.
                                -->
                                <table style="padding-top: 20px; width: 100%;" class="table table-bordered table-striped table-hover" id="listpersonnel">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">PROVINCE</th>
                                            <th scope="col">COMMUNE</th>
                                            <th scope="col">NOM</th>
                                            <th scope="col">CONTACT</th>
                                            <th scope="col">PROFIL</th>
                                            <th scope="col">ETAT</th>
                                            <th scope="col">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Ajout/Modification -->
<div class="modal fade" id="staticBackdroppersonnel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdroppersonnelLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdroppersonnelLabel"><strong id="modalTitle">Ajout d'un utilisateur</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="userForm" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="NOM" class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="NOM" id="NOM" class="form-control">
                                <div class="invalid-feedback">Le nom est obligatoire</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="PRENOM" class="form-label">Prénom <span class="text-danger">*</span></label>
                                <input type="text" name="PRENOM" id="PRENOM" class="form-control">
                                <div class="invalid-feedback">Le prénom est obligatoire</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ID_SEXE" class="form-label">Genre <span class="text-danger">*</span></label>
                                <select name="ID_SEXE" id="ID_SEXE" class="form-select">
                                    <option value="">Sélectionner</option>
                                    <option value="1">Homme</option>
                                    <option value="2">Femme</option>
                                </select>
                                <div class="invalid-feedback">Veuillez sélectionner le genre</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="DATE_NAISSANCE" class="form-label">Date naissance <span class="text-danger">*</span></label>
                                <input type="date" name="DATE_NAISSANCE" id="DATE_NAISSANCE" class="form-control">
                                <div class="invalid-feedback">La date de naissance est obligatoire</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="TEL" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="tel" name="TEL" id="TEL" class="form-control" placeholder="Ex.71458089">
                                <div class="invalid-feedback">Le téléphone doit contenir entre 8 et 15 chiffres</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="EMAIL" class="form-label">Email</label>
                                <input type="email" name="EMAIL" id="EMAIL" class="form-control" placeholder="Ex.julesyuliyusi@gmail.com">
                                <div class="invalid-feedback">Format d'email invalide</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="PROVINCE_ID" class="form-label">Province <span class="text-danger">*</span></label>
                                <select name="PROVINCE_ID" id="PROVINCE_ID" class="form-select" onchange="loadCommunes(this.value)">
                                    <option value="">Sélectionner</option>
                                    <?php foreach ($provinces as $prov): ?>
                                        <option value="<?php echo $prov->PROVINCE_ID ?>"><?php echo $prov->PROVINCE_NAME ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Veuillez sélectionner une province</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="COMMUNE_ID" class="form-label">Commune <span class="text-danger">*</span></label>
                                <select name="COMMUNE_ID" id="COMMUNE_ID" class="form-select">
                                    <option value="">Sélectionner d'abord une province</option>
                                </select>
                                <div class="invalid-feedback">Veuillez sélectionner une commune</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="ID_PROFIL" class="form-label">Profil <span class="text-danger">*</span></label>
                                <select name="ID_PROFIL" id="ID_PROFIL" class="form-select">
                                    <option value="">Sélectionner</option>
                                    <?php foreach ($profil as $keyf) {?>
                                        <option value="<?php echo $keyf->ID_PROFIL ?>"><?php echo $keyf->PRO_DESCR ?></option>
                                    <?php }?>
                                </select>
                                <div class="invalid-feedback">Veuillez sélectionner un profil</div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="USER_ID" id="USER_ID">
                </form>
                <div id="responseMessage" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" id="btnsb" class="lodge-primary">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer cet utilisateur ?</p>
                <p class="text-muted small">Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" id="btnConfirmDelete" class="btn btn-danger">Supprimer</button>
            </div>
        </div>
    </div>
</div>

<?php echo view('includes/footer'); ?>

<style>
    /* Le champ reste au-dessus des éléments de défilement DataTables. */
    .ahamr-user-search {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        position: relative;
        z-index: 2;
    }

    .ahamr-user-search input {
        width: min(360px, 100%);
        max-width: 100%;
        position: relative;
        pointer-events: auto;
    }

    @media (max-width: 576px) {
        .ahamr-user-search { flex-wrap: wrap; justify-content: flex-start; }
        .ahamr-user-search input { width: 100%; }
    }
</style>

<script type="text/javascript">
let deleteId = null;
let editingUserId = null;

$(document).ready(function() {
    liste();

    // Recherche globale pilotée par l'API DataTables (côté serveur).
    // L'événement "input" fonctionne également avec le collage et l'effacement.
    // On conserve la saisie et on limite les requêtes avec un court délai.
    let searchTimer = null;
    $('#userTableSearch').on('input', function () {
        const term = this.value;
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            if ($.fn.DataTable.isDataTable('#listpersonnel')) {
                $('#listpersonnel').DataTable().search(term).draw();
            }
        }, 300);
    });
});

/**
 * Initialise la liste des utilisateurs.
 * - Les données sont chargées côté serveur (AJAX).
 * - Colonnes 0 (No) et 7 (Action) non triables.
 * - La recherche est exécutée par le contrôleur PHP côté serveur.
 * - Les exportations déjà disponibles sont conservées.
 */
function liste() {
    // Lors d'un ajout / modification / suppression : rafraîchir les données
    // sans recréer DataTables ni perdre le terme recherché.
    if ($.fn.DataTable.isDataTable('#listpersonnel')) {
        $('#listpersonnel').DataTable().ajax.reload(null, false);
        return;
    }

    const row_count = 10000;
    $('#listpersonnel').DataTable({
        "processing": true,
        "serverSide": true,
        "searching": true,
        "searchDelay": 0, // Le délai est géré par le champ personnalisé.
        // Tri initial du serveur : USER_ID décroissant.
        // La colonne No est calculée et ne doit pas servir au tri.
        "order": [],
        "ajax": {
            url: "<?php echo base_url('admin/listeuser') ?>",
            type: "POST",
            // DataTables transmet automatiquement search[value], start,
            // length, draw et order. Ne pas remplacer ces paramètres.
            dataSrc: function (response) {
                return response.data || [];
            },
            error: function (xhr) {
                console.error('Erreur AJAX liste utilisateurs :', xhr.responseText);
                showNotification('error', 'Erreur lors de la recherche des utilisateurs. Consultez la console du navigateur.');
            }
        },
        lengthMenu: [
            [10, 50, 100, row_count],
            [10, 50, 100, "All"]
        ],
        pageLength: 10,
        // 8 colonnes : conserver un affichage exploitable sur écran étroit.
        "scrollX": true,
        "autoWidth": false,
        // No (index 0) et Action (index 7) ne sont pas triables.
        "columnDefs": [{
            "targets": [0, 7],
            "orderable": false
        }],
        // Suppression de 'f' : masque l'ancien champ DataTables non saisissable.
        // La recherche reste active avec 'searching: true'.
        dom: 'Brtlip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        language: {
            "sProcessing": "Traitement en cours...",
            "sSearch": "Rechercher&nbsp;:",
            "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
            "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
            "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
            "sInfoPostFix": "",
            "sLoadingRecords": "Chargement en cours...",
            "sZeroRecords": "Aucun &eacute;l&eacute;ment &agrave; afficher",
            "sEmptyTable": "Aucune donn&eacute;e disponible dans le tableau",
            "oPaginate": {
                "sFirst": "Premier",
                "sPrevious": "Pr&eacute;c&eacute;dent",
                "sNext": "Suivant",
                "sLast": "Dernier"
            },
            "oAria": {
                "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
            }
        }
    });
}

// Charger les communes par province
function loadCommunes(provinceId, selectedCommuneId = null) {
    const communeSelect = document.getElementById('COMMUNE_ID');
    communeSelect.innerHTML = '<option value="">Chargement...</option>';
    communeSelect.disabled = true;

    if (!provinceId) {
        communeSelect.innerHTML = '<option value="">Sélectionner d\'abord une province</option>';
        communeSelect.disabled = false;
        return;
    }

    fetch('<?php echo base_url("admin/getCommunesByProvince") ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'province_id=' + encodeURIComponent(provinceId)
    })
    .then(response => response.json())
    .then(data => {
        communeSelect.innerHTML = '<option value="">Sélectionner</option>';
        data.forEach(commune => {
            const option = document.createElement('option');
            option.value = commune.COMMUNE_ID;
            option.textContent = commune.COMMUNE_NAME;
            // Sélectionner la commune si elle correspond
            if (selectedCommuneId && commune.COMMUNE_ID == selectedCommuneId) {
                option.selected = true;
            }
            communeSelect.appendChild(option);
        });
        communeSelect.disabled = false;
    })
    .catch(() => {
        communeSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        communeSelect.disabled = false;
    });
}

// Ouvrir le modal pour ajouter
function openAddModal() {
    editingUserId = null;
    document.getElementById('modalTitle').textContent = 'Ajout d\'un utilisateur';
    document.getElementById('userForm').reset();
    document.getElementById('USER_ID').value = '';
    document.getElementById('COMMUNE_ID').innerHTML = '<option value="">Sélectionner d\'abord une province</option>';
    document.getElementById('responseMessage').innerHTML = '';
    $(".is-invalid").removeClass("is-invalid");
    $(".invalid-feedback").remove();

    const modal = new bootstrap.Modal(document.getElementById('staticBackdroppersonnel'));
    modal.show();
}

// Modifier un utilisateur
function editUser(userId) {
    $('#loadingOverlay').show();

    $.ajax({
        url: "<?php echo base_url('admin/getuser') ?>/" + userId,
        type: "POST",
        dataType: "json",
        success: function(response) {
            $('#loadingOverlay').hide();
            if (response.success) {
                fillFormData(response.data);
                editingUserId = userId;
                document.getElementById('modalTitle').textContent = 'Modification de l\'utilisateur';
                document.getElementById('responseMessage').innerHTML = '';
                $(".is-invalid").removeClass("is-invalid");
                $(".invalid-feedback").remove();

                const modal = new bootstrap.Modal(document.getElementById('staticBackdroppersonnel'));
                modal.show();
            } else {
                showNotification('error', response.message || 'Erreur de chargement');
            }
        },
        error: function() {
            $('#loadingOverlay').hide();
            showNotification('error', 'Erreur de connexion');
        }
    });
}

// Remplir le formulaire avec les données
function fillFormData(data) {
    document.getElementById('NOM').value = data.NOM || '';
    document.getElementById('PRENOM').value = data.PRENOM || '';
    document.getElementById('TEL').value = data.TEL || '';
    document.getElementById('EMAIL').value = data.EMAIL || '';
    document.getElementById('DATE_NAISSANCE').value = data.DATE_NAISSANCE || '';
    document.getElementById('ID_SEXE').value = data.ID_SEXE || '';
    document.getElementById('ID_PROFIL').value = data.ID_PROFIL || '';
    document.getElementById('USER_ID').value = data.USER_ID || '';

    // Charger la province et la commune
    if (data.PROVINCE_ID) {
        document.getElementById('PROVINCE_ID').value = data.PROVINCE_ID;
        // Passer la commune sélectionnée en paramètre
        loadCommunes(data.PROVINCE_ID, data.COMMUNE_ID);
    }
}


// Supprimer un utilisateur
function deleteUser(id) {
    deleteId = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

$("#btnConfirmDelete").on("click", function() {
    if (!deleteId) return;

    $('#loadingOverlay').show();
    $(this).prop('disabled', true).text('Suppression...');

    $.ajax({
        url: "<?php echo base_url('admin/deleteuser') ?>/" + deleteId,
        type: "POST",
        dataType: "json",
        success: function(response) {
            $('#loadingOverlay').hide();
            $("#btnConfirmDelete").prop('disabled', false).text('Supprimer');
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();

            if (response.success) {
                showNotification('success', response.message);
                liste();
            } else {
                showNotification('error', response.message || 'Erreur lors de la suppression');
            }
        },
        error: function() {
            $('#loadingOverlay').hide();
            $("#btnConfirmDelete").prop('disabled', false).text('Supprimer');
            showNotification('error', 'Erreur de connexion');
        }
    });
});

// Enregistrer (Ajout ou Modification)
$("#btnsb").on("click", function(e) {
    e.preventDefault();

    $(".is-invalid").removeClass("is-invalid");
    $(".invalid-feedback").remove();
    let isValid = true;

    let nom = $("#NOM").val();
    if (nom.trim() === "") {
        isValid = false;
        $("#NOM").addClass("is-invalid");
        if (!$("#NOM").next().hasClass('invalid-feedback')) {
            $("#NOM").after('<div class="invalid-feedback">Le nom est obligatoire.</div>');
        }
    }

    let prenom = $("#PRENOM").val();
    if (prenom === "") {
        isValid = false;
        $("#PRENOM").addClass("is-invalid");
        if (!$("#PRENOM").next().hasClass('invalid-feedback')) {
            $("#PRENOM").after('<div class="invalid-feedback">Le prénom est obligatoire.</div>');
        }
    }

    let ID_SEXE = $("#ID_SEXE").val();
    if (ID_SEXE === "") {
        isValid = false;
        $("#ID_SEXE").addClass("is-invalid");
        if (!$("#ID_SEXE").next().hasClass('invalid-feedback')) {
            $("#ID_SEXE").after('<div class="invalid-feedback">Veuillez sélectionner le genre.</div>');
        }
    }

    let tel = $("#TEL").val();
    let telRegex = /^[0-9]{8,15}$/;
    if (!telRegex.test(tel)) {
        isValid = false;
        $("#TEL").addClass("is-invalid");
        if (!$("#TEL").next().hasClass('invalid-feedback')) {
            $("#TEL").after('<div class="invalid-feedback">Le téléphone doit contenir entre 8 et 15 chiffres.</div>');
        }
    }

    let DATE_NAISSANCE = $("#DATE_NAISSANCE").val();
    if (DATE_NAISSANCE.trim() === "") {
        isValid = false;
        $("#DATE_NAISSANCE").addClass("is-invalid");
        if (!$("#DATE_NAISSANCE").next().hasClass('invalid-feedback')) {
            $("#DATE_NAISSANCE").after('<div class="invalid-feedback">La date de naissance est obligatoire.</div>');
        }
    }

    let ID_PROFIL = $("#ID_PROFIL").val();
    if (ID_PROFIL === "") {
        isValid = false;
        $("#ID_PROFIL").addClass("is-invalid");
        if (!$("#ID_PROFIL").next().hasClass('invalid-feedback')) {
            $("#ID_PROFIL").after('<div class="invalid-feedback">Veuillez sélectionner un profil.</div>');
        }
    }

    let PROVINCE_ID = $("#PROVINCE_ID").val();
    if (PROVINCE_ID === "") {
        isValid = false;
        $("#PROVINCE_ID").addClass("is-invalid");
        if (!$("#PROVINCE_ID").next().hasClass('invalid-feedback')) {
            $("#PROVINCE_ID").after('<div class="invalid-feedback">Veuillez sélectionner une province.</div>');
        }
    }

    let COMMUNE_ID = $("#COMMUNE_ID").val();
    if (COMMUNE_ID === "") {
        isValid = false;
        $("#COMMUNE_ID").addClass("is-invalid");
        if (!$("#COMMUNE_ID").next().hasClass('invalid-feedback')) {
            $("#COMMUNE_ID").after('<div class="invalid-feedback">Veuillez sélectionner une commune.</div>');
        }
    }

    let EMAIL = $("#EMAIL").val();
    if (EMAIL.trim() !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(EMAIL)) {
        isValid = false;
        $("#EMAIL").addClass("is-invalid");
        if (!$("#EMAIL").next().hasClass('invalid-feedback')) {
            $("#EMAIL").after('<div class="invalid-feedback">Format d\'email invalide.</div>');
        }
    }

    const userForm = document.getElementById("userForm");

    if (isValid) {
        let formData = new FormData(userForm);
        if (editingUserId) {
            formData.append('USER_ID', editingUserId);
        }

        $("#btnsb").prop('disabled', true).text('Envoi en cours...');
        $.ajax({
            url: "<?php echo base_url('admin/createuser') ?>",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            beforeSend: function() {
                $('#loadingOverlay').show();
            },
            success: function(response) {
                if (response.success) {
                    $('#responseMessage').html("<div class='alert alert-success'>" + response.message + "</div>").fadeIn();
                    bootstrap.Modal.getInstance(document.getElementById('staticBackdroppersonnel')).hide();
                    liste();
                    showNotification('success', response.message);
                } else {
                    if (response.errors) {
                        let msg = '';
                        Object.values(response.errors).forEach(err => {
                            msg += err + '<br>';
                        });
                        $('#responseMessage').html("<div class='alert alert-danger'>" + msg + "</div>").fadeIn();
                    } else {
                        $('#responseMessage').html("<div class='alert alert-danger'>" + response.message + "</div>").fadeIn();
                    }
                }
            },
            error: function(xhr, status, error) {
                $('#responseMessage').html("<div class='alert alert-danger'>Une erreur s'est produite : " + error + "</div>").fadeIn();
            },
            complete: function() {
                $("#btnsb").prop('disabled', false).text('Enregistrer');
                $('#loadingOverlay').hide();
                setTimeout(() => {
                    $('#responseMessage').fadeOut();
                }, 5000);
            }
        });
    }
});

// Réinitialiser mot de passe
function resetPassword(userId) {
    if (confirm("Voulez-vous vraiment réinitialiser le mot de passe de cet utilisateur ?")) {
        $('#loadingOverlay').show();
        $.ajax({
            url: "<?php echo base_url('admin/resetPassword') ?>",
            type: "POST",
            data: { user_id: userId },
            dataType: "json",
            success: function(response) {
                $('#loadingOverlay').hide();
                if (response.status === "success") {
                    showNotification('success', 'Mot de passe réinitialisé avec succès');
                    liste();
                } else {
                    showNotification('error', response.message || 'Erreur');
                }
            },
            error: function() {
                $('#loadingOverlay').hide();
                showNotification('error', 'Erreur de connexion');
            }
        });
    }
}

// Activer / désactiver utilisateur
function toggleUserStatus(userId, action) {
    let message = action === 0 ? "Voulez-vous activer cet utilisateur ?" : "Voulez-vous désactiver cet utilisateur ?";
    if (confirm(message)) {
        $('#loadingOverlay').show();
        $.ajax({
            url: "<?php echo base_url('admin/toggleStatus') ?>",
            type: "POST",
            data: { user_id: userId, action: action },
            dataType: "json",
            success: function(response) {
                $('#loadingOverlay').hide();
                if (response.status === "success") {
                    showNotification('success', 'Statut mis à jour avec succès');
                    liste();
                } else {
                    showNotification('error', response.message || 'Erreur');
                }
            },
            error: function() {
                $('#loadingOverlay').hide();
                showNotification('error', 'Erreur de connexion');
            }
        });
    }
}

// Notification
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    notification.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 5000);
}
</script>