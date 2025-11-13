<?php
if (!file_exists(APPPATH . 'config/database.php')) {
    redirect(base_url('installation/index')); // Replace 'installation' with your actual redirect path
}