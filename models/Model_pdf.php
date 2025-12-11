<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_pdf extends CI_Model {

    function _mpdf($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed by system on @GT-Artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        ob_end_flush();       
    }


    function _mpdf_kop($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        $this->mpdf->SetHTMLHeader('<img src="' . base_url() . 'images/logoartdeco.jpg" height="50" width="150"/>    ');
        $this->mpdf->SetHTMLFooter('<img src="' . base_url() . 'images/footer.jpeg"/>');
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        //$this->mpdf->SetFooter('Printed on @GT-Artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        //$this->mpdf->Output('Surat.pdf', 'D');
        ob_end_flush();       
    }


    function _mpdf_bpw($judul='',$isi='',$lMargin=10,$rMargin=10,$font=12,$orientasi='') {
        
        ini_set("memory_limit","512M");
        $this->load->library('mpdf');
        
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        
        //$this->mpdf->SetHeader('SIMAKDA||');
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on travel_artdeco @ {DATE j-m-Y H:i:s} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);
         
        $this->mpdf->Output();
    }

    function _mpdf_legal($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        $this->mpdf->_setPageSize('Legal',$orientasi);
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on @GT-Artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        ob_end_flush();       
    }


   function _mpdf_legal_landscape($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='1',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        $this->mpdf->_setPageSize('Legal-L',$orientasi);
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on @GT-Artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        ob_end_flush();       
    }

    function _mpdf_surat($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        $this->mpdf->_setPageSize('A4',$orientasi);
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        //$this->mpdf->SetFooter('Printed on @GT-Artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        ob_end_flush();       
    }


    function _mpdf_memo($judul='',$isi='',$lMargin='',$rMargin='',$font=0,$orientasi='',$ada_halaman='', $hal='') {
        
        //ini_set("memory_limit","512M");
        ob_clean();
        $this->load->library('mpdf');
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->SetLeftMargin = $lMargin;
        $this->mpdf->SetRightMargin = $rMargin;
        $this->mpdf->_setPageSize('Legal',$orientasi);
        //$this->mpdf->SetHeader('SIMAKDA||');
        
        if ($hal==''){
            $hal1=1;
        } 
        if($hal!=''){
            $hal1=$hal;
        }
        if($ada_halaman == "y"){
            $this->mpdf->SetHeader('||Page {PAGENO} / {nb}|');
        }
        
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on @GT-Artdeco {DATE j-m-Y}');
        
        $this->mpdf->AddPage($orientasi,'',$hal1,'1','off',$lMargin,$rMargin);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);         
        $this->mpdf->Output();
        ob_end_flush();       
    }

    
}
