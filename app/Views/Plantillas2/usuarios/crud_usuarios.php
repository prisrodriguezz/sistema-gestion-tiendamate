    <div>
        <!--recuperamos datos con la función Flashdata para mostrarlos-->

        <?php if (session()->getFlashdata('success')) {
            echo "
      <div class='mt-3 mb-3 ms-3 me-3 h4 text-center alert alert-success alert-dismissible'>
      <button type='button' class='btn-close' data-bs-dismiss='alert'></button>" . session()->getFlashdata('success') . "
        </div>";
        } ?>
    </div>

<div class="container mt-5" id="ContenedorCrudProductos">
    <h1 style="text-align: center; text-transform: uppercase; font-weight: bold; font-style: perpetua;
        border-bottom: 2px solid #7DA128; font-size: 25px;" class="mt-4">LISTA DE USUARIOS DADOS DE ALTA</h1>
    
    <div class="row py-2 d-flex justify-content-between">
        <!-- Formulario de búsqueda y filtro -->
        <div class="col-md-8">
            <form method="GET" action="">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="search" placeholder="Buscar por nombre de usuario" value="<?php echo esc($search ?? '', 'attr'); ?>">
                    <select class="form-select" name="select" id="select">
                        <option value="" <?php echo ($select ?? '') === '' ? 'selected' : ''; ?>>Todos los usuarios</option>
                        <option value="1" <?php echo ($select ?? '') == '1' ? 'selected' : ''; ?>>Administradores</option>
                        <option value="2" <?php echo ($select ?? '') == '2' ? 'selected' : ''; ?>>Clientes</option>
                    </select>
                    <button class="btn btn-dark" type="submit">Buscar</button>
                    <?php if (!empty($search) || !empty($select)) : ?>
                        <a href="<?php echo base_url('crud-usuarios'); ?>" class="btn btn-warning">Borrar filtros</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
        <table class="table custom-table mt-2">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Apellido</th>
                    <th scope="col">Usuario</th>
                    <th scope="col">Email</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Perfil</th>
                    <th scope="col">Accion</th>
                </tr>
            </thead>
            <tbody>
                <!--foreach recorre cada elemento del array $usuarios ya filtrado desde el controlador-->
                <?php if (empty($usuarios)) : ?>
                    <tr>
                        <td colspan="8" class="text-center">Nombre de usuario inexistente</td>
                    </tr>
                <?php else : ?>
                    <?php foreach($usuarios as $usuario): ?>
                        <!--Detalles del usuario-->
                        <tr>
                            <th><?php echo esc($usuario['id_usuario']) ?></th>
                            <th><?php echo esc($usuario['nombre']) ?></th>
                            <th><?php echo esc($usuario['apellido']) ?></th>
                            <th><?php echo esc($usuario['nombre_usuario']) ?></th>
                            <th><?php echo esc($usuario['email']) ?></th>
                            <th><?php echo esc($usuario['telefono']) ?></th>
                            <th><?php echo esc($usuario['descripcion']) ?></th>


                            <!--Acciones-->
                            <th>
                                <?php if(session()->id_usuario != $usuario['id_usuario']) : ?> 
                                    <form method="post" action="<?php echo base_url('eliminar-usuario/' . $usuario['id_usuario']); ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Dar de baja</button>
                                    </form>
                                <?php endif ?>
                            </th>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?> 
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between mt-3 mb-5">
        <a href="<?php echo base_url('usuarios-eliminados'); ?>" class="btn btn-danger">VER USUARIOS DADOS DE BAJA</a>
    </div>
</div>