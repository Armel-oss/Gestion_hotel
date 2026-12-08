01-etape :
    - inscription
        - Page :
            - inscription.php
              - formulaire :
                - nom
                - prénom
                - email
                - mot de passe
                - confirmation du mot de passe
        - Contrôleur :
            - InscriptionController.php
        - Validation :
            - Vérifier que tous les champs sont remplis
            - Vérifier que l'email est valide
            - Vérifier que le mot de passe et la confirmation correspondent
            - Vérifier que l'email n'est pas déjà utilisé
        - fonction : 
            - createUser (User user)
            - hasher le mot de passe
        - route
            - POST /inscription
        - models
            - User.php

     
