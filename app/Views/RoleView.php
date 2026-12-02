<?php echo view('includes/head'); ?>
<?php echo view('includes/sidebar'); ?>

<!--begin::App Main-->
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Rôles</h3>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="lodge-primary float-end" data-bs-toggle="modal" data-bs-target="#staticRole">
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
                            <table class="table table-bordered table-striped table-hover" id="table-role">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Rôle</th>
                                        <th>Route</th>
                                        <th>ACTION</th>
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
</main>

<!-- Modal Ajout/Modification -->
<div class="modal fade" id="staticRole" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticRoleLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticRoleLabel"><strong id="modalTitle">Ajout d'un rôle</strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="roleForm">
                    <div class="mb-3">
                        <label for="DESCR_ROLE" class="form-label">Rôle <span class="text-danger">*</span></label>
                        <input type="text" name="DESCR_ROLE" id="DESCR_ROLE" class="form-control" placeholder="Ex: Gestion des infrastructures, ..." maxlength="100">
                        <div class="invalid-feedback">Le rôle est obligatoire</div>
                    </div>

                    <div class="mb-3">
                        <label for="ROUTE" class="form-label">Route <span class="text-danger">*</span></label>
                        <input type="text" name="ROUTE" id="ROUTE" class="form-control" placeholder="Ex: admin/dashboard, gestionnaire/*, ..." maxlength="255">
                        <div class="invalid-feedback">La route est obligatoire</div>
                    </div>

                    <input type="hidden" name="ID_ROLE" id="ID_ROLE">
                </form>
                <div id="responseMessage" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" id="btnSave" class="lodge-primary">Enregistrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirmation de suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer ce rôle ?</p>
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

<script>
$(document).ready(function() {
    loadRoleData();
});

let deleteId = null;

function loadRoleData() {
    $('#table-role').DataTable({
        "processing": true,
        "destroy": true,
        "serverSide": true,
        "order": [[1, 'asc']],
        "ajax": {
            url: "<?php echo base_url('admin/role/liste') ?>",
            type: "POST",
            data: {}
        },
        "columnDefs": [{
            "targets": [3],
            "orderable": false
        }],
        "language": {
            "sProcessing": "Traitement en cours...",
            "sSearch": "Rechercher&nbsp;:",
            "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
            "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
            "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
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

// Ouvrir le modal pour ajouter
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Ajout d\'un rôle';
    document.getElementById('roleForm').reset();
    document.getElementById('ID_ROLE').value = '';
    document.getElementById('DESCR_ROLE').classList.remove('is-invalid');
    document.getElementById('ROUTE').classList.remove('is-invalid');
    document.getElementById('responseMessage').innerHTML = '';

    const modal = new bootstrap.Modal(document.getElementById('staticRole'));
    modal.show();
}

// Modifier un rôle
function editRole(id) {
    $('#loadingOverlay').show();

    $.ajax({
        url: "<?php echo base_url('admin/role/get') ?>/" + id,
        type: "POST",
        dataType: "json",
        success: function(response) {
            $('#loadingOverlay').hide();
            if (response.success) {
                document.getElementById('modalTitle').textContent = 'Modification du rôle';
                document.getElementById('ID_ROLE').value = response.data.ID_ROLE;
                document.getElementById('DESCR_ROLE').value = response.data.DESCR_ROLE;
                document.getElementById('ROUTE').value = response.data.ROUTE;
                document.getElementById('DESCR_ROLE').classList.remove('is-invalid');
                document.getElementById('ROUTE').classList.remove('is-invalid');
                document.getElementById('responseMessage').innerHTML = '';

                const modal = new bootstrap.Modal(document.getElementById('staticRole'));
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

// Enregistrer
$("#btnSave").on("click", function() {
    // Réinitialiser les erreurs
    $(".is-invalid").removeClass("is-invalid");
    $(".invalid-feedback").remove();
    let isValid = true;

    let descr_role = $("#DESCR_ROLE").val().trim();
    if (descr_role === "") {
        isValid = false;
        $("#DESCR_ROLE").addClass("is-invalid").after('<div class="invalid-feedback">Le rôle est obligatoire.</div>');
    }

    let route = $("#ROUTE").val().trim();
    if (route === "") {
        isValid = false;
        $("#ROUTE").addClass("is-invalid").after('<div class="invalid-feedback">La route est obligatoire.</div>');
    }

    if (!isValid) {
        return;
    }

    let formData = new FormData(document.getElementById('roleForm'));
    $("#btnSave").prop('disabled', true).text('Envoi en cours...');

    $.ajax({
        url: "<?php echo base_url('admin/role/save') ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function() {
            $('#loadingOverlay').show();
        },
        success: function(response) {
            $('#loadingOverlay').hide();
            if (response.success) {
                $('#responseMessage').html("<div class='alert alert-success'>" + response.message + "</div>").fadeIn();
                bootstrap.Modal.getInstance(document.getElementById('staticRole')).hide();
                loadRoleData();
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
            $('#loadingOverlay').hide();
            $('#responseMessage').html("<div class='alert alert-danger'>Une erreur s'est produite : " + error + "</div>").fadeIn();
        },
        complete: function() {
            $("#btnSave").prop('disabled', false).text('Enregistrer');
            setTimeout(() => {
                $('#responseMessage').fadeOut();
            }, 5000);
        }
    });
});

// Supprimer un rôle
function deleteRole(id) {
    deleteId = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

$("#btnConfirmDelete").on("click", function() {
    if (!deleteId) return;

    $('#loadingOverlay').show();
    $(this).prop('disabled', true).text('Suppression...');

    $.ajax({
        url: "<?php echo base_url('admin/role/delete') ?>/" + deleteId,
        type: "POST",
        dataType: "json",
        success: function(response) {
            $('#loadingOverlay').hide();
            $("#btnConfirmDelete").prop('disabled', false).text('Supprimer');
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();

            if (response.success) {
                showNotification('success', response.message);
                loadRoleData();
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