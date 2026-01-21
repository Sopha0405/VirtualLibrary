<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#newtrabajo">						
            Nuevo trabajo
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
                <tr>
                    <th>Codigo</th>
                    <th>Gestión</th>
                    <th>Título</th>
                    <th>Producto</th>
                    <th>Documento</th>
                    <th>Area</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->model->Listar() as $r): ?>
                <tr>
                    <td><?php echo $r->codigo; ?></td>
                    <td><?php echo $r->gestion; ?></td>
                    <td><?php echo $r->titulo; ?></td>
                    <td><a href="<?php echo $r->producto; ?>" target="_blank" style="color: blue; text-decoration: underline;">
                     <?php echo $r->producto; ?> </a>
                    </td>
                    <td><?php if (!empty($r->documento)): ?>
                        <a href="<?php echo $r->documento; ?>" target="_blank">Ver </a> |
                        <a href="<?php echo $r->documento; ?>" download> Descargar</a>
                        <?php else: ?>No disponible<?php endif; ?>
                    </td>
                    <td><?php echo $r->area; ?></td>
                    <td>
                        <div class="btn-group">
                            <a data-toggle="modal" data-target="#edit_<?php echo $r->codigo; ?>" class="btn icon icon-left btn-primary">
                                <i data-feather="edit"></i>
                            </a>
                            <a data-toggle="modal" data-target="#delete_<?php echo $r->codigo; ?>" class="btn icon icon-left btn-danger">
                                <i data-feather="trash-2"></i>
                            </a>                        
                        </div>    
                    </td>    
                </tr>
                <!-- MODAL EDITAR trabajo -->
                <div class="modal fade" id="edit_<?php echo $r->codigo; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->codigo; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h4>Editar trabajo</h4>
                                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>			
                            </div>
                            <div class="modal-body">
                                <form id="frm-trabajo-edit" action="?c=trabajo&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="codigo" value="<?php echo $r->codigo; ?>">
                                    <input type="hidden" name="documento_actual" value="<?php echo $r->documento; ?>">

                                    <div class="form-group">
                                        <label>Gestión</label>
                                        <input type="text" name="gestion" class="form-control" value="<?php echo $r->gestion; ?>" required>
                                    </div>
                                    <div class="row">
                                        <?php $cat = $this->model->ListasDesplegable('tipo');?>
                                        <div class="form-group label-floating">
                                        <label class="control-label">TIPO</label>
                                    </div>
                                    <div class="form-group label-floating">
                                        <select name="id_tipo" class="form-control">
                                        <option value="">Seleccione una tipo</option>
                                        <?php foreach ($cat as $reg):?>
                                            <option value="<?php echo $reg->id;?>"
                                            <?php echo ($r->id_tipo==$reg->id) ? 'selected': ''; ?>>
                                            <?php echo $reg->nombre; ?>  
                                        </option>
                                        <?php endforeach; ?>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Título</label>
                                        <input type="text" name="titulo" class="form-control" value="<?php echo $r->titulo; ?>" required>
                                    </div>
                                    <div class="row">
                                        <?php $cat = $this->model->ListasDesplegable('carrera');?>
                                            <div class="form-group label-floating">
                                                <label class="control-label">CARRERA</label>
                                            </div>
                                        <div class="form-group label-floating">
                                            <select name="codigo_carrera" class="form-control">
                                                <option value="">Seleccione una carrera</option>
                                                    <?php foreach ($cat as $reg):?>
                                                    <option value="<?php echo $reg->codigo;?>"
                                                    <?php echo ($r->codigo_carrera==$reg->codigo) ? 'selected': ''; ?>>
                                                    <?php echo $reg->nombre; ?>  
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Producto</label>
                                        <input type="text" name="producto" class="form-control" value="<?php echo $r->producto; ?>" required>
                                    </div>
                                    <div class="row">
                                        <?php $cat = $this->model->ListasDesplegable('area');?>
                                        <div class="form-group label-floating">
                                        <label class="control-label">AREA</label>
                                    </div>
                                    <div class="form-group label-floating">
                                    <select name="id_area" class="form-control">
                                        <option value="">Seleccione una area</option>
                                        <?php foreach ($cat as $reg):?>
                                            <option value="<?php echo $reg->id;?>"
                                            <?php echo ($r->id_area==$reg->id) ? 'selected': ''; ?>>
                                            <?php echo $reg->descripcion; ?>  
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    </div>
                                    </div>
                                    <div class="row">
                                    <div class="col-sm-3">
                                        <label class="label-control">Fecha</label>
                                    </div>
                                        <div class="col-sm-9">
                                            <input type="date" name="fec_pres" class="form-control" value="<?php echo $r->fec_pres; ?>">
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" name="editar_documento" id="editar_documento_<?php echo $r->codigo; ?>" class="form-check-input">
                                        <label class="form-check-label" for="editar_documento_<?php echo $r->codigo; ?>">Editar documento</label>
                                    </div>
                                    <div id="upload_section_<?php echo $r->codigo; ?>" style="display: none;">
                                        <label for="documento">Subir nuevo documento (PDF)</label>
                                        <input type="file" name="documento" id="documento_<?php echo $r->codigo; ?>" class="form-control" accept=".pdf">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" name="actualizar" class="btn btn-info">
                                            <i data-feather="edit"></i>&nbsp;&nbsp;Editar
                                        </button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                                            <i data-feather="x-circle"></i> cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIN DEL MODAL EDITAR trabajo -->
                <!-- MODAL ELIMINAR trabajo -->
                <div class="modal fade" id="delete_<?php echo $r->codigo; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-warning">
                                <h4 class="modal-title">Eliminar Registro de trabajo</h4>
                                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->titulo; ?></h2>
                            </div>
                            <div class="modal-footer">
                                <a href="?c=trabajo&a=Eliminar&codigo=<?php echo $r->codigo; ?>" class="btn btn-warning">
                                    Eliminar
                                </a>    					
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    <i data-feather="x-circle"></i> Cancelar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>                
                <!-- FIN DEL MODAL ELIMINAR trabajo -->
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL NUEVO trabajo -->
<div class="modal fade" id="newtrabajo">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo trabajo</h4>
                <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
            </div>
            <div class="modal-body">
                <form id="frm-trabajo" action="?c=trabajo&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="fec_reg" value="<?php echo date('Y-m-d'); ?>">    	
                    <div class="form-group label-floating">
                        <label class="control-label">Codigo</label>
                        <input type="number" name="codigo" value="Ingrese Codigo" class="form-control" required>
                    </div>
                    <div class="form-group label-floating">
                        <label class="control-label">Gestion</label>
                        <input type="text" name="gestion" value="Ingrese Gestion" class="form-control" required>
                    </div>
                    <div class="form-group label-floating">
                        <label class="control-label">Titulo</label>
                        <input type="text" name="titulo" value="Ingrese Titulo" class="form-control" required>
                    </div>
                    <div class="row">
                        <?php $cat = $this->model->ListasDesplegable('carrera');?>
                        <div class="form-group label-floating">
                            <label class="control-label">CARRERA</label>
                        </div>
                        <div class="form-group label-floating">
                            <select name="codigo_carrera" class="form-control">
                                <option value="">Seleccione una carrera</option>
                                <?php foreach ($cat as $reg):?>
                                    <option value="<?php echo $reg->codigo;?>">
                                            <?php echo $reg->nombre; ?>  
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group label-floating">
                        <label class="control-label">Producto</label>
                        <input type="text" name="producto" value="Ingrese Proyecto" class="form-control" required>
                    </div>
                    <div class="row">
                        <?php $cat = $this->model->ListasDesplegable('tipo');?>
                        <div class="form-group label-floating">
                            <label class="control-label">TIPO</label>
                        </div>
                        <div class="form-group label-floating">
                            <select name="id_tipo" class="form-control">
                                <option value="">Seleccione una tipo</option>
                                <?php foreach ($cat as $reg):?>
                                    <option value="<?php echo $reg->id;?>">
                                            <?php echo $reg->nombre; ?>  
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group label-floating">
                        <label class="control-label">Fecha de presentacion</label>
                        <input type="date" name="fec_pres" value="Ingrese Fecha" class="form-control" required>
                    </div>
                    <div class="row">
                        <?php $cat = $this->model->ListasDesplegable('area');?>
                        <div class="form-group label-floating">
                            <label class="control-label">AREA</label>
                        </div>
                        <div class="form-group label-floating">
                            <select name="id_area" class="form-control">
                                <option value="">Seleccione una area</option>
                                <?php foreach ($cat as $reg):?>
                                    <option value="<?php echo $reg->id;?>">
                                            <?php echo $reg->descripcion; ?>  
                                    </option>
                                    <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group label-floating">
                        <label class="control-label">Documento</label>
                        <input type="file" name="documento" class="form-control" accept=".pdf" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="agregar" class="btn btn-info"><i data-feather="send"></i>&nbsp;&nbsp;Enviar</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- FIN DEL MODAL NUEVO trabajo -->
<script>
document.querySelectorAll('.form-check-input[name="editar_documento"]').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const codigo = this.id.split('_')[2]; // Extraer el código del ID
        const uploadSection = document.getElementById(`upload_section_${codigo}`);
        uploadSection.style.display = this.checked ? 'block' : 'none';
    });
});

</script>
