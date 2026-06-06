<?php

session_start();
session_unset();        // Supprime toutes les variables de session
session_destroy();      // Détruit la session
        echo '<script>
                
                    window.location.href = "http://localhost/projetboutiqueV2/livraison/connexion.php";
                
              </script>';
exit();
?>