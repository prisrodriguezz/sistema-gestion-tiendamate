<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class IntegridadComprasYEsquema extends Migration
{
    public function up()
    {
        // Convertir campos monetarios de FLOAT a DECIMAL(10,2)
        $this->db->query('ALTER TABLE `productos` MODIFY `precio` DECIMAL(10,2) NOT NULL, MODIFY `precio_venta` DECIMAL(10,2) NOT NULL');
        $this->db->query('ALTER TABLE `ventas_cabecera` MODIFY `total_venta` DECIMAL(10,2) NOT NULL');
        $this->db->query('ALTER TABLE `ventas_detalle` MODIFY `precio` DECIMAL(10,2) NOT NULL');

        // Agregar columnas de trazabilidad de pago en ventas_cabecera si no existen
        if (! $this->db->fieldExists('metodo_pago', 'ventas_cabecera')) {
            $this->forge->addColumn('ventas_cabecera', [
                'metodo_pago' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => true,
                    'after'      => 'total_venta',
                ],
                'descuento' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'null'       => false,
                    'default'    => '0.00',
                    'after'      => 'metodo_pago',
                ],
                'recargo' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'null'       => false,
                    'default'    => '0.00',
                    'after'      => 'descuento',
                ],
            ]);
        }

        // Agregar restricciones UNIQUE si aún no existen
        $this->addUniqueIfNotExists('usuarios', 'uq_usuarios_nombre_usuario', 'nombre_usuario');
        $this->addUniqueIfNotExists('usuarios', 'uq_usuarios_email', 'email');
        $this->addUniqueIfNotExists('categorias', 'uq_categorias_nombre', 'nombre_categoria');
    }

    public function down()
    {
        $this->dropIndexIfExists('usuarios', 'uq_usuarios_nombre_usuario');
        $this->dropIndexIfExists('usuarios', 'uq_usuarios_email');
        $this->dropIndexIfExists('categorias', 'uq_categorias_nombre');

        if ($this->db->fieldExists('recargo', 'ventas_cabecera')) {
            $this->forge->dropColumn('ventas_cabecera', ['metodo_pago', 'descuento', 'recargo']);
        }
    }

    private function addUniqueIfNotExists(string $table, string $indexName, string $column): void
    {
        $exists = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName])->getResult();
        if (empty($exists)) {
            $this->db->query("ALTER TABLE `{$table}` ADD UNIQUE KEY `{$indexName}` (`{$column}`)");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        $exists = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName])->getResult();
        if (! empty($exists)) {
            $this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
}
