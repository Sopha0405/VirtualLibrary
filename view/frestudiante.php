<div class="card">
    <div class="card-header">
        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#newestudiante">						
            Nuevo Estudiante
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-striped mb-0" style="background-color: white;">
            <thead class="bg-info text-white">
                <tr>
                <th>ci</th>
				<th>Nombre</th>
				<th>Apellidos</th>
				<th>Genero</th>
				<th>Correo</th>
				<th>Telefono</th>
				<th>Cod SAGA</th>
				<th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($this->model->Listar() as $r): ?>
                <tr>
                <td><?php echo $r->ci; ?></td>
                <td><?php echo $r->nombre; ?></td>
                <td><?php echo $apellido = $r->a_paterno . ' ' . $r->a_materno; ?></td>
                <td><?php echo $r->genero; ?></td>
                <td><?php echo $r->correo; ?></td> 
                <td><?php echo $r->telefono; ?></td>                                        
                <td><?php echo $r->codigo_saga; ?></td>
                    <td>
                        <div class="btn-group">
							<a data-toggle="modal" data-target="#edit_<?php echo $r->ci; ?>" class="btn icon icon-left btn-primary"><i data-feather="edit"></i></a>
							<a data-toggle="modal" data-target="#delete_<?php echo $r->ci; ?>" class="btn icon icon-left btn-danger"><i data-feather="trash-2"></i></a>                        
						</div>    
                    </td>    
                </tr>
                <!-- MODAL EDITAR docente -->
                <div class="modal fade" id="edit_<?php echo $r->ci; ?>" tabindex="-1" role="dialog" aria-labelledby="editLabel_<?php echo $r->ci; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h4>Editar Estudiante</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">
                            	<form id="frm-docente-edit" action="?c=estudiante&a=InsEditar&ac=editar" method="post" enctype="multipart/form-data">
                            		<input type="hidden" name="ci" value="<?php echo $r->ci; ?>">
                            		<div class="form-group">
                                		<label>Nombre</label>
                                		<input type="text" name="nombre" class="form-control" value="<?php echo $r->nombre; ?>" required>
                            		</div>
									<div class="form-group label-floating">
										<label class="control-label">Apellido Paterno</label>
                                		<input type="text" name="a_paterno" class="form-control" value="<?php echo $r->a_paterno; ?>" required>
									</div>
									<div class="form-group label-floating">
										<label class="control-label">Apellido Materno</label>
                                		<input type="text" name="a_materno" class="form-control" value="<?php echo $r->a_materno; ?>"  required>
									</div>
									<div class="form-group">
										<label class="control-label">Genero</label>
										<select input type="text" name="genero" class="form-control" value="<?php echo $r->genero; ?>"  required>
											<option>M</option>
											<option>F</option>
										</select>
									</div>
							    	<div class="form-group label-floating">
								    	<label class="control-label">Correo</label>
                                    	<input type="email" name="correo" class="form-control"  value="<?php echo $r->correo; ?>" required>
                                	</div>
									<div class="form-group label-floating">
										<label class="control-label">Telefono</label>
                                    	<input type="text" name="telefono" class="form-control" value="<?php echo $r->telefono; ?>"  required>
                                	</div>
									<div class="form-group label-floating">
										<label class="control-label">Cod SAGA</label>
                                    	<input type="text" name="cod_saga" class="form-control" value="<?php echo $r->codigo_saga; ?>"  required>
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
                <!-- FIN DEL MODAL EDITAR docente -->
                <!-- MODAL ELIMINAR docente -->
                <div class="modal fade" id="delete_<?php echo $r->ci; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
							<div class="modal-header bg-warning">
								<h4 class="modal-title">Eliminar Registro de docente</h4>
								<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
                            </div>
                            <div class="modal-body">    
                                <p class="text-center">¿Está seguro de ELIMINAR el registro?</p>
                                <h2 class="text-center"><?php echo $r->nombre." ".$apellido; ?></h2>
                            </div>
                            <div class="modal-footer">
								<a href="?c=estudiante&a=Eliminar&ci=<?php echo $r->ci; ?>" class="btn btn-warning">Eliminar</a>    					
								<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>                
				<!-- FIN DEL MODAL ELIMINAR docente -->
                <!-- FIN DEL foreach -->
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- MODAL NUEVO docente -->
<div class="modal fade" id="newestudiante">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4>Nuevo Estudiante</h4>
				<button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close"><i data-feather="x"></i></button>			
			</div>
            <div class="modal-body">
            	<form id="frm-docente" action="?c=estudiante&a=InsEditar&ac=nuevo" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="estado" value="1">
                    <input type="hidden" name="fec_reg" value="<?php echo date('Y-m-d'); ?>">    	
                        <div class="form-group label-floating">
							<label class="control-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">Apellido Paterno</label>
                            <input type="text" name="a_paterno" class="form-control" required>
						</div>
						<div class="form-group label-floating">
							<label class="control-label">Apellido Materno</label>
                            <input type="text" name="a_materno" class="form-control"  required>
						</div>
						<div class="form-group label-floating">
							<label class="control-label">CI</label>
                            <input type="number" name="ci" class="form-control" required>
                        </div>
						<div class="form-group">
						 	<label class="control-label">Año de Ingreso</label>
                                <input type="date" name="anio_ingreso" class="form-control" required>
						</div>
						<div class="form-group">
							<label class="control-label">Genero</label>
							<select input type="text" name="genero" class="form-control"  required>
								<option>M</option>
								<option>F</option>
							</select>
						</div>
						<div class="form-group label-floating">
							<label class="control-label">Correo</label>
                            <input type="email" name="correo" class="form-control"  required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">Telefono</label>
                            <input type="text" name="telefono" class="form-control"  required>
                        </div>
						<div class="form-group label-floating">
							<label class="control-label">Cod SAGA</label>
                            <input type="text" name="cod_saga" class="form-control"  required>
                        </div>
					<div class="modal-footer">
    					<button type="submit" name="agregar" class="btn btn-info"><i data-feather="send"></i>&nbsp;&nbsp;Enviar</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal"><i data-feather="x-circle"></i> cancelar</button>
					</div>
				</form>
            </di>
        </div>
    </div>
</div>

<!-- FIN DEL MODAL NUEVO docente -->
