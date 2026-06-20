<?php

require_once __DIR__ . '/../config/config.php';

// Ręczne dołączenie wszystkich klas (zamiast autoloadera)
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controller/NoteController.php';
require_once __DIR__ . '/../src/Model/Database.php';
require_once __DIR__ . '/../src/Model/Note.php';
require_once __DIR__ . '/../src/Model/Attachment.php';
require_once __DIR__ . '/../src/Repository/NoteRepository.php';
require_once __DIR__ . '/../src/Validator.php';

// Uruchom router
$router = new Router();
$router->dispatch();