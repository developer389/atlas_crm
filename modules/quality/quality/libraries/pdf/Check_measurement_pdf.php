<?php

defined('BASEPATH') or exit('No direct script access allowed');

include_once(LIBSPATH . 'pdf/App_pdf.php');

class Check_measurement_pdf extends App_pdf
{
    protected $measurement;

    public function __construct($measurement = [])
    {
        $this->measurement = is_array($measurement) ? $measurement : [];

        parent::__construct();

        $title = isset($this->measurement['measurement_code']) && $this->measurement['measurement_code'] !== ''
            ? (string) $this->measurement['measurement_code']
            : 'CHECK-MEASUREMENT';

        $this->SetTitle($title);
    }

    public function prepare()
    {
        $this->set_view_vars($this->measurement);

        return $this->build();
    }

    protected function type()
    {
        return 'check_measurement';
    }

    protected function file_path()
    {
        return module_dir_path(QUALITY_MODULE_NAME, 'views/pdf/check_measurement_pdf.php');
    }
}

