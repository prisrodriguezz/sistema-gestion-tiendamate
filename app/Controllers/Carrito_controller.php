<?php

namespace App\Controllers;

use App\Models\producto_model;
use App\Models\usuario_model;
use App\Models\ventasCabecera_model;
use App\Models\ventasDetalle_model;

class Carrito_controller extends BaseController {
    public function __construct(){
        helper(['form', 'url']);

        $session = session();
        $cart = \Config\Services::cart();
        $cart->contents();
    }

    //agrega al carrito
    public function agregar($id = null) {

        $cart = \Config\Services::Cart();
        $request = \Config\Services::request();

        $productoModel = new producto_model();
        $producto = $productoModel->where('id_producto', $id)->first();

        if (!$producto || ($producto['eliminado'] ?? 'NO') === 'SI' || (int) $producto['stock'] <= 0) {
            return redirect()->back()->withInput();
        }

        $cart->insert(array(
            'id'    => $producto['id_producto'],
            'qty'   => 1,
            'price' => $producto['precio_venta'],
            'name'  => $producto['nombre_producto'],
            'imagen' => $producto['url_imagen'],
        ));

        return redirect()->back()->withInput();
    }

    //visualizar carrito
    public function carrito_view(){
        $productoModel = new producto_model();

        $productos = $productoModel->orderBy('id_producto', 'DESC')->findAll();

        $data = [
            'productos' => $productos,
            'titulo' => 'Carrito - Mates Norestes'
        ];

        return $this->render('Plantillas2/carrito/carrito_view', $data);
    }

    //actualiza el carrito
    public function actualizar_carrito(){
        $cart = \Config\Services::Cart();

        $request = \Config\Services::request();

        $cart->update(array(
            'id'    => $request->getPost('id'),
            'qty'   => 1,
            'price' => $request->getPost('precio_venta'),
            'name'  => $request->getPost('nombre_producto'),
        ));

        return redirect()->back()->withInput();
    }

    //suma un producto mas del seleccionado
    public function sumar_carrito($rowid = null){

        $cart = \Config\Services::cart();
        $item = $cart->getItem($rowid);

        if ($item) {
            $productoModel = new producto_model();
            $producto = $productoModel->where('id_producto', $item['id'])->first();

            if ($producto && $item['qty'] < $producto['stock']) {
                $cart->update(array(
                    'rowid' => $rowid,
                    'qty' => $item['qty'] + 1
                ));
            }
        }

        return redirect()->back()->withInput();
    }

    //resta un producto del seleccionado
    public function restar_carrito($rowid = null){

        $cart = \Config\Services::cart();
        $item = $cart->getItem($rowid);

        if ($item && $item['qty'] > 1) {
            $cart->update(array(
                'rowid' => $rowid,
                'qty' => $item['qty'] - 1
            ));
        }

        return redirect()->back()->withInput();
    }

    //elimina el producto del carrito
    public function remover_producto($rowid) {
   
        $cart = \Config\Services::Cart();
        $request = \Config\Services::request();

        //Si $rowid es "all" destruye el carrito
        if ($rowid==="all"){
            $cart->destroy();
        }else{ //Sino destruye sola fila seleccionada
            $cart->remove($rowid);
        }

        // Redirige a la misma página que se encuentra
        return redirect()->back()->withInput();
    }

    //elimina el carrito completo
    public function eliminar_carrito(){
        $cart = \Config\Services::cart();
        $session = session();

        $cart->destroy();
        $session->set('cart', 0);

        return redirect()->to(base_url('view-catalogo'));
    }

    //borra el carrito una vez finalizada la compra
    public function borrar_carrito(){
        $cart = \Config\Services::cart();//para que incluya el $cart
        $cart->destroy();

        return redirect()->back()->withInput();
    }

    //finaliza compra, redirige a la vista de pago
    public function procesar_compra(){

        // Obtener los datos del carrito
        $cart = \Config\Services::cart()->contents();

        if (empty($cart)) {
            return redirect()->to('view-catalogo');
        }

        // Calcular el total de la compra
        $total = 0;
        foreach ($cart as $item) {
            $total += floatval($item['subtotal']);
        }

        // Preparar los datos para mostrar en la vista finalizar_compra.php
        $data = [
            'cart' => $cart,
            'total' => $total,
        ];

        $data['titulo'] = 'Finalizar compra - Mates Norestes';
        return $this->render('Plantillas2/carrito/finalizar_compra', $data);
    }

    //registra compra
    public function guardar_compra(){

        $session = session();
        $cartService = \Config\Services::cart();
        $cart = $cartService->contents();

        if (empty($cart)) {
            return redirect()->to('view-catalogo');
        }

        // Obtener y validar el método de pago seleccionado del formulario
        $selectedPaymentMethod = $this->request->getPost('payment-method');
        $metodosPermitidos = ['transferencia', 'credito', 'naranja', 'paypal'];
        if (!in_array($selectedPaymentMethod, $metodosPermitidos, true)) {
            $session->setFlashdata('error', 'Debe seleccionar un método de pago válido.');
            return redirect()->to('finalizar-compra');
        }

        //Inicialización de Modelos
        $venta_detalle = new ventasDetalle_model();
        $venta_cabecera = new ventasCabecera_model();
        $producto = new producto_model();

        //Recorre cada elemento en el carrito y suma los subtotales para obtener el total de la compra
        $total = 0;
        foreach ($cart as $item):
            $total += floatval($item['subtotal']);
        endforeach;

        // Calcula las variables relacionadas con el método de pago seleccionado
        $descuento = 0;
        $recargo = 0;
        $nuevo_total = $total;
        switch ($selectedPaymentMethod) {
            case 'transferencia':
                $metodo_pago = "Transferencia";
                $descuento = round($total * 0.25, 2); // Descuento del 25%
                $nuevo_total = round($total - $descuento, 2);
                break;
            case 'credito':
                $metodo_pago = "Tarjeta de Crédito";
                break;
            case 'naranja':
                $metodo_pago = "Con Naranja";
                break;
            case 'paypal':
                $metodo_pago = "PayPal";
                $recargo = round($total * 0.05, 2); // Recargo del 5%
                $nuevo_total = round($total + $recargo, 2);
                break;
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        //Prepara un array con los datos de la cabecera de la venta
        $venta = array(
            'fecha'       => date('Y-m-d H:i:s'),
            'usuario_id'  => $session->get('id_usuario'),
            'total_venta' => $nuevo_total,
            'metodo_pago' => $metodo_pago,
            'descuento'   => $descuento,
            'recargo'     => $recargo,
        );

        //Inserta estos datos en la base de datos y obtiene el ID de la cabecera recién creada
        $cabecera_id = $venta_cabecera->insert($venta);
        if (!$cabecera_id) {
            $db->transRollback();
            $session->setFlashdata('error', 'No se pudo registrar la compra. Intente nuevamente.');
            return redirect()->to('finalizar-compra');
        }

        //Recorre cada elemento en el carrito y guarda detalle + descuenta stock de forma atómica
        foreach ($cart as $item):
            $v_venta_detalle = array(
                'venta_id'    => $cabecera_id,
                'producto_id' => $item['id'],
                'cantidad'    => $item['qty'],
                'precio'      => $item['price'],
            );

            $venta_detalle->insert($v_venta_detalle);

            if (!$producto->sacar_del_stock($item['id'], $item['qty'])) {
                $db->transRollback();
                $session->setFlashdata('error', 'Stock insuficiente para el producto: ' . $item['name']);
                return redirect()->to('finalizar-compra');
            }
        endforeach;

        if ($db->transStatus() === false) {
            $db->transRollback();
            $session->setFlashdata('error', 'Error al procesar la compra. Intente nuevamente.');
            return redirect()->to('finalizar-compra');
        }

        $db->transCommit();

        //Crea un array con los datos necesarios para mostrar en la vista de la factura
        $data = array('titulo' => 'Compra Finalizada - Mates Norestes',
            'cabecera_id_front' => $cabecera_id,
            'ventas_detalle' => $venta_detalle->where('venta_id', $cabecera_id)->findAll(),
            'productos' => $producto->orderBy('id_producto', 'DESC')->findAll(),
            'total' => $total,
            'metodo_pago' => $metodo_pago,
            'nuevo_total' => $nuevo_total,
            'descuento' => $descuento,
            'recargo' => $recargo,
        );

        $data['perfil_id'] = $session->get('id_usuario');
        $data['nombre_apellido'] = $session->get('nombre') . " " . $session->get('apellido');
        $data['cabecera_id'] = $cabecera_id;
        $data['email'] = $session->get('email');
        $data['fecha'] = date('Y-m-d');

        //vaciar el carrito de compras después de confirmar la transacción
        $cartService->destroy();

        return $this->render('Plantillas2/carrito/compra_finalizada_view', $data);
    }
}