@extends('adminlte::page')

@section('content_header')
    <h1><b>Estudiantes/Editar datos del estudiante</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Lleno los datos del formulario</h3>
                </div>
                <div class="card-body">
                    <form action="{{url('admin/estudiantes',$estudiante->id)}}" method='post' enctype="multipart/form-data">
                        @csrf
                        @method("PUT")
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Nombre del rol</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                                        </div>                                        
                                        <select name="rol" id="" class="form-control" style="pointer-events: none">                                        
                                            @foreach ($roles as $rol)
                                                @if($rol->name == 'Estudiante')
                                                    <option value="{{$rol->name}}" {{$rol->name == 'Estudiante' ? 'selected':''}}>{{$rol->name}}</option>                                                                                                    
                                                @else
                                                    <option value="">No existe un rol estudiante</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('rol')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Nombres</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="nombres" id="nombres" value="{{ old('nombres',$estudiante->nombres) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('nombres')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Apellido Paterno</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="paterno" id="paterno" value="{{ old('paterno',$estudiante->paterno) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('paterno')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Apellido Materno</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="materno" id="materno" value="{{ old('materno',$estudiante->materno) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('materno')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                        </div>
                        <div class="row">                        
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Carnet de Identidad</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="ci" id="ci" value="{{ old('ci',$estudiante->ci) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('ci')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de Nacimiento</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        </div>
                                        <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ old('fecha_nacimiento',$estudiante->fecha_nacimiento) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('fecha_nacimiento')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Telefono</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="number" class="form-control" name="telefono" id="telefono" value="{{ old('telefono',$estudiante->telefono) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('telefono')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Email</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        </div>
                                        <input type="email" class="form-control" name="email" id="email" value="{{ old('email',$estudiante->usuario->email) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('email')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                        </div>
                        <div class="row"> 
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Referencia Celular</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        </div>
                                        <input type="number" class="form-control" name="ref_celular" id="ref_celular" value="{{ old('ref_celular',$estudiante->ref_celular) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('ref_celular')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>                                                 
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Parentesco</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="parentesco" id="parentesco" value="{{ old('parentesco',$estudiante->parentesco) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('materno')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>  
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Profesion</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="profesion" id="profesion" value="{{ old('profesion',$estudiante->profesion) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('profesion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Direccion</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="direccion" id="direccion" value="{{ old('direccion',$estudiante->direccion) }}" placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('direccion')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>                            
                            </div>                            
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Foto</label><b> (*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-image"></i></span>
                                        </div>
                                        <input type="file" id="file" class="form-control" name="foto">
                                    </div>
                                    <output id="list">
                                        <img src="{{ url($estudiante->foto)}}" alt="" width="150px">
                                    </output>
                                    @error('foto')
                                        <small style="color: red">{{$message}}</small>
                                    @enderror
                                </div>    
                                
                                <script>
                                    function archivo(evt) {
                                        var files = evt.target.files; // FileList object
                                        // Obtenemos la imagen del campo "file".
                                        for (var i = 0, f; f = files[i]; i++) {
                                            // Solo admitimos imágenes.
                                            if (!f.type.match('image.*')) {
                                                continue;
                                            }
                                            var reader = new FileReader();
                                            reader.onload = (function(theFile) {
                                                return function(e) {
                                                    // Insertamos la imagen
                                                    document.getElementById("list").innerHTML = ['<img class="thumb thumbnial" src="', e.target.result, '" title="', escape(theFile.name), '" width="70%">'
                                                    ].join('');
                                                };
                                            })(f);
                                            reader.readAsDataURL(f);
                                        }
                                    }
                                    document.getElementById('file').addEventListener('change', archivo, false);
                                </script>                    
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/estudiantes')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-success">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop