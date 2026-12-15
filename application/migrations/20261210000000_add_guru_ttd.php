<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_add_guru_ttd extends CI_Migration {

    public function up() {
        $this->load->dbforge();
        if (!$this->db->field_exists('tanda_tangan', 'master_guru')) {
            $fields = [
                'tanda_tangan' => [
                    'type' => 'LONGTEXT',
                    'null' => TRUE
                ]
            ];
            $this->dbforge->add_column('master_guru', $fields);
        }

        if ($this->db->field_exists('npsn', 'setting')) {
            $this->dbforge->modify_column('setting', [
                'npsn' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE
                ]
            ]);
        }
    }
}
