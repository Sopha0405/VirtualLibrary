<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#newcarrera">						
            Nuevo carrera
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
                <tr>
                <th>codigo</th>
				<th>Nombre</th>
				<th>Aniversario</th>
				<th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($this->model->Listar() as $r): ?>
                <tr>
                <td><?php echo $r->codigo; ?></td>
                <td><?php echo $r->nombre; ?></td>                                 
                <td><?php echo $r->anio_creacion; ?></td>
                    <td>
                        <div class="btn-group">
							<a data-toggle="modal" data-target="#edit_<?php echo $r->codigo; ?>" class="btn icon icon-left btn-primary"><i data-feather="edit"></i></a>
							<a data-toggle="modal" data-target="#delete_<?php echo $r->codigo; ?>" class="btn icon icon-left btn-danger"><i data-feather="trash-2"></i></a>                        
						</div>    
                    </td>    
                </tr>
                <!-- MODAL EDITAR carrera -->
                <div class="modal fade" id="edit_<?php echo $r->codigo; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->codigo; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h4>Editar carrera</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">
                            	<form id="frm-carrera-edit" action="?c=carrera&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                            		<input type="hidden" name="codigo" value="<?php echo $r->codigo; ?>">
                            		<div class="form-group">
                                		<label>Nombre</label>
                                		<input type="text" name="nombre" class="form-control" value="<?php echo $r->nombre; ?>" required>
                            		</div>
									<div class="form-group label-floating">
										<label class="control-label">Aniversario</label>
                                		<input type="date" name="anio_creacion" class="form-control" value="<?php echo $r->anio_creacion; ?>" required>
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
                <!-- FIN DEL MODAL EDITAR carrera -->
                <!-- MODAL ELIMINAR carrera -->
                <div class="modal fade" id="delete_<?php echo $r->codigo; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
							<div class="modal-header bg-warning">
								<h4 class="modal-title">Eliminar Registro de carrera</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->nombre; ?></h2>
                            </div>
                            <div class="modal-footer">
								<a href="?c=carrera&a=Eliminar&codigo=<?php echo $r->codigo; ?>" class="btn btn-warning">Eliminar</a>    					
								<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>                
				<!-- FIN DEL MODAL ELIMINAR carrera -->
                <!-- FIN DEL foreach -->
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- MODAL NUEVO carrera -->
<div class="modal fade" id="newcarrera">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo carrera</h4>
				<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
			</div>
            <div class="modal-body">
            	<form id="frm-carrera" action="?c=carrera&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="estado" value="1">
                    <input type="hidden" name="fec_reg" value="<?php echo date('Y-m-d'); ?>">    	
                        <div class="form-group label-floating">
							<label class="control-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">codigo</label>
                            <input type="text" name="codigo" class="form-control" required>
                        </div>
						<div class="form-group">
						 	<label class="control-label">Aniversario</label>
                                <input type="date" name="anio_creacion" class="form-control" required>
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

<!-- FIN DEL MODAL NUEVO carrera -->
