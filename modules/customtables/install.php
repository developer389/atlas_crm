<?php

defined('BASEPATH') || exit('No direct script access allowed');

$my_files_list = [
    APPPATH.'config/my_hooks.php'      => module_dir_path('customtables', '/resources/application/config/my_hooks.php'),
    VIEWPATH.'admin/tables/my_proposals.php'      => module_dir_path('customtables', '/resources/application/views/admin/tables/my_proposals.php'),
];

// Copy each file in $my_files_list to its actual path if it doesn't already exist
foreach ($my_files_list as $actual_path => $resource_path) {
    if (!file_exists($actual_path)) {
        copy($resource_path, $actual_path);
    }
}



/*End of file install.php */
