<?php
namespace App\Libraries;

require_once('template/dompdf/autoload.inc.php');

use Dompdf\Dompdf;

class Pdf
{
        protected $ci;

        public function __construct()
        {
                $this->ci =& get_instance();
        }

        public function generate($view, $data = array(), $filename = 'Laporan', $paper = 'Legal', $orientation='portrait')
        {
                $dompdf = new Dompdf();

                $html = $this->ci->load->view($view, $data, TRUE);
                $dompdf->loadHtml($html);
                $dompdf->set_option('isRemoteEnabled', TRUE);
                $dompdf->setPaper($paper, $orientation);
                // Render the HTML as PDF

                $dompdf->render();
                $dompdf->stream( $filename . ".pdf", array("Attachment" => FALSE));

        }
}