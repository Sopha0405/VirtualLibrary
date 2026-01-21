<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#newarea">						
            Nuevo area
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
                <tr>
                <th>Codigo</th>
				<th>Nombre</th>
				<th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($this->model->Listar() as $r): ?>
                <tr>
                <td><?php echo $r->id; ?></td>
                <td><?php echo $r->descripcion; ?></td>                                 
                    <td>
                        <div class="btn-group">
							<a data-toggle="modal" data-target="#edit_<?php echo $r->id; ?>" class="btn icon icon-left btn-primary"><i data-feather="edit"></i></a>
							<a data-toggle="modal" data-target="#delete_<?php echo $r->id; ?>" class="btn icon icon-left btn-danger"><i data-feather="trash-2"></i></a>                        
						</div>    
                    </td>    
                </tr>
                <!-- MODAL EDITAR area -->
                <div class="modal fade" id="edit_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->id; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h4>Editar area</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">
                            	<form id="frm-area-edit" action="?c=area&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                            		<input type="hidden" name="id" value="<?php echo $r->id; ?>">
                            		<div class="form-group">
                                		<label>descripcion</label>
                                		<input type="text" name="descripcion" class="form-control" value="<?php echo $r->descripcion; ?>" required>
                            		</div>
									<div class="modal-footer">
    									<button type="submit" name="actualizar" class="btn btn-info"><i data-feather="edit"></i>&nbsp;&nbsp;Editar</button>
										<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> cancelar</button>
									</div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIN DEL MODAL EDITAR area -->
                <!-- MODAL ELIMINAR area -->
                <div class="modal fade" id="delete_<?php echo $r->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
							<div class="modal-header bg-warning">
								<h4 class="modal-title">Eliminar Registro de area</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->descripcion; ?></h2>
                            </div>
                            <div class="modal-footer">
								<a href="?c=area&a=Eliminar&id=<?php echo $r->id; ?>" class="btn btn-warning">Eliminar</a>    					
								<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>                
				<!-- FIN DEL MODAL ELIMINAR area -->
                <!-- FIN DEL foreach -->
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- MODAL NUEVO area -->
<div class="modal fade" id="newarea">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo area</h4>
				<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
			</div>
            <div class="modal-body">
            	<form id="frm-area" action="?c=area&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="estado" value="1">
                    <input type="hidden" name="fecha_registro" value="<?php echo date('Y-m-d'); ?>">    	
                        <div class="form-group label-floating">
							<label class="control-label">descripcion</label>
                            <input type="text" name="descripcion" class="form-control" required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">id</label>
                            <input type="text" name="id" class="form-control" required>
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

<!-- FIN DEL MODAL NUEVO area -->
