<?php

require_once 'config.php';
session_start();

// Variables pour les messages
$message = '';
$message_type = '';

// Traitement des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        try {
            switch ($action) {
                case 'new':
                    // Ajouter une nouvelle tâche
                    if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
                        $title = trim($_POST['title']);
                        $stmt = $pdo->prepare("INSERT INTO todo (title) VALUES (?)");
                        $stmt->execute([$title]);
                        $message = "Tâche ajoutée avec succès !";
                        $message_type = 'success';
                    }
                    break;
                    
                case 'toggle':
                    // Basculer l'état done
                    $stmt = $pdo->prepare("UPDATE todo SET done = NOT done WHERE id = ?");
                    $stmt->execute([$id]);
                    $message = "État de la tâche modifié !";
                    $message_type = 'info';
                    break;
                    
                case 'delete':
                    // Supprimer une tâche
                    $stmt = $pdo->prepare("DELETE FROM todo WHERE id = ?");
                    $stmt->execute([$id]);
                    $message = "Tâche supprimée avec succès !";
                    $message_type = 'warning';
                    break;
            }
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
            $message_type = 'danger';
        }
    }
}

// Récupérer toutes les tâches pour l'affichage
try {
    $stmt = $pdo->query("SELECT * FROM todo ORDER BY created_at DESC");
    $taches = $stmt->fetchAll();
} catch (PDOException $e) {
    $taches = [];
    $message = "Erreur lors du chargement des tâches : " . $e->getMessage();
    $message_type = 'danger';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoList</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-dark bg-primary">
                        <div class="container-fluid">
                            <span class="navbar-brand mb-0 h1">
                                ToDo List
                            </span>
                            <span class="navbar-text">
                                <?php echo count($taches); ?> tâche(s)
                            </span>
                        </div>
                    </nav>
    <div class="container">

  
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                
                <!-- voici le contenue pour les taches -->
                <div class="card">
                    
                    <div class="card-body">
                        <!-- Messages -->
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Formulaire d'ajout -->
                        <div class="mb-4">
                            <form method="POST" action="" class="row g-3">
                                <div class="col-12">
                                    <label for="title" class="form-label fw-bold">Nouvelle tâche</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" 
                                           class="form-control" 
                                           id="title" 
                                           name="title" 
                                           placeholder="Task title" 
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" 
                                            class="btn btn-primary w-100 h-100"
                                            name="action" 
                                            value="new">
                                        <i class="fas fa-plus me-2"></i>Ajouter
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <hr>
                        
                        <!-- ici voici l'affichage de mes taches -->
                        <h5 class="mb-3 fw-bold">Liste des tâches</h5>
                        
                        <?php if (empty($taches)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune tâche pour le moment. S'il vous plait ajouter au moins une taches !</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($taches as $tache): ?>
                                    <div class="list-group-item task-item 
                                        <?php echo $tache['done'] ? 'list-group-item-success' : 'list-group-item-warning'; ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 <?php echo $tache['done'] ? 'text-decoration-line-through text-muted' : ''; ?>">
                                                    <?php echo htmlspecialchars($tache['title']); ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="far fa-clock me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($tache['created_at'])); ?>
                                                </small>
                                            </div>
                                            
                                            <!-- Formulaire pour ajouté les taches -->
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                                                
                                                <!-- Bouton Toggle -->
                                                <button type="submit" 
                                                        name="action" 
                                                        value="toggle"
                                                        class="btn btn-sm <?php echo $tache['done'] ? 'btn-warning' : 'btn-success'; ?> btn-action me-2"
                                                        title="<?php echo $tache['done'] ? 'Marquer comme non terminée' : 'Marquer comme terminée'; ?>">
                                                    <i class="fas <?php echo $tache['done'] ? 'fa-undo' : 'fa-check'; ?>"></i>
                                                </button>
                                                
                                                <!-- Bouton Delete -->
                                                <button type="submit" 
                                                        name="action" 
                                                        value="delete"
                                                        class="btn btn-sm btn-danger btn-action"
                                                        title="Supprimer"
                                                        onclick="return confirm('Supprimer cette tâche ?');">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Suivie de l'état des taches en statistique -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="row text-center">
                                <div class="col">
                                    <h5><?php echo count($taches); ?></h5>
                                    <small class="text-muted">Total</small>
                                </div>
                                <div class="col">
                                    <?php 
                                    $completed = array_filter($taches, function($t) { 
                                        return $t['done']; 
                                    });
                                    ?>
                                    <h5 class="text-success"><?php echo count($completed); ?></h5>
                                    <small class="text-muted">Terminées</small>
                                </div>
                                <div class="col">
                                    <h5 class="text-warning"><?php echo count($taches) - count($completed); ?></h5>
                                    <small class="text-muted">En cours</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Fermer les alertes après 5 secondes
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Focus sur le champ d'ajout
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('title').focus();
        });
    </script>
</body>
</html>