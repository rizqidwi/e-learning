<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lebarkan kolom no_hp guru agar mampu menyimpan nomor WhatsApp
 * (format 08xx maupun 62xx) dan pastikan kolom no_wa tersedia.
 */
class Migration_widen_guru_no_hp extends CI_Migration {

    public function up() {
        $this->load->dbforge();
        if (!$this->db->table_exists('master_guru')) {
            return;
        }

        if ($this->db->field_exists('no_hp', 'master_guru')) {
            $this->dbforge->modify_column('master_guru', [
                'no_hp' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE
                ]
            ]);
        }

        if (!$this->db->field_exists('no_wa', 'master_guru')) {
            $this->dbforge->add_column('master_guru', [
                'no_wa' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE,
                    'after' => 'no_hp'
                ]
            ]);
        }
    }

    public function down() {
        $this->load->dbforge();
        if ($this->db->table_exists('master_guru') && $this->db->field_exists('no_hp', 'master_guru')) {
            $this->dbforge->modify_column('master_guru', [
                'no_hp' => [
                    'type' => 'VARCHAR',
                    'constraint' => 13,
                    'null' => TRUE
                ]
            ]);
        }
    }
}
