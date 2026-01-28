<?php
        include 'dbcon.php';
        extract($_POST);
        extract($_GET);

                
                $save=mysqli_query($con,"INSERT INTO `message`(`id`, `nom`, `pre`, `e-mail`, `objet`, `msg`) VALUES ('','$nom','$pre','$email','$sjt','$msg')")or die(mysqli_error($con));
                $id=mysqli_insert_id($con);
                
        

                if($save){
                        echo "<script type='text/javascript'>alert('Votre message à été bien envoyer!');</script>";
                        echo "<script>document.location='index.php'</script>"; 
                        }
                        else{
                                echo "<script type='text/javascript'>alert('Echec d'envoie, veuillez réesseyez!');</script>";
                                echo "<script>document.location='#contact-section'</script>";
                        }

?>;