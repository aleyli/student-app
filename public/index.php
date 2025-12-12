<?php
if (php_sapi_name() !== 'cli') {
    header('Location: /students');
    exit;
}
echo "Open a browser and visit /students to view the student list.";
