<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Language extends CI_Controller {

    public function switch_lang($language = "") {
        if ($language != "") {
            // Save the selected language in session
            $this->session->set_userdata('site_lang', $language);
        }
        
        // Redirect back to the previous page
        redirect($_SERVER['HTTP_REFERER']);
    }
}
