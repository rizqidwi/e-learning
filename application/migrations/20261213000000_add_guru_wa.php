<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_add_guru_wa extends CI_Migration {

    public function up() {
        $this->load->dbforge();
        if ($this->db->table_exists('master_guru') && !$this->db->field_exists('no_wa', 'master_guru')) {
            $fields = [
                'no_wa' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE,
                    'after' => 'no_hp'
                ]
            ];
            $this->dbforge->add_column('master_guru', $fields);
        }
    }
}
