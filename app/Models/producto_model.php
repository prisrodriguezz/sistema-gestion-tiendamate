<?php
namespace App\Models;
use CodeIgniter\Model;


class producto_model extends Model{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    protected $allowedFields = [
        'nombre_producto', 
        'url_imagen', 
        'categoria_id', 
        'precio', 
        'precio_venta', 
        'stock', 
        'stock_min', 
        'descripcion', 
        'eliminado'
    ];

    //devuelve productos filtrados para visualizar en el catalogo
    public function get_productos($limit, $offset){
        return $this->where('eliminado', 'NO')
                    ->where('stock > stock_min')
                    ->findAll($limit, $offset);
    }

    public function sacar_del_stock($id, $cantidad_que_saco): bool
    {
        $cantidad = (int) $cantidad_que_saco;
        if ($cantidad <= 0) {
            return false;
        }

        $this->db->table($this->table)
            ->set('stock', 'stock - ' . $cantidad, false)
            ->where('id_producto', (int) $id)
            ->where('stock >=', $cantidad)
            ->update();

        return $this->db->affectedRows() > 0;
    }
} 