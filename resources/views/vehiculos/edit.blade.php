<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vehículo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { color: #1a1a2e; margin-bottom: 20px; text-align: center; }
        .form-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #374151; font-size: 14px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .btn { display: inline-block; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn-success { background: #22c55e; color: white; }
        .btn-success:hover { background: #16a34a; }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
        .text-danger { color: #ef4444; font-size: 12px; margin-top: 4px; }
        input.error { border-color: #ef4444; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Vehículo</h1>

        <div class="form-card">
            <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca" value="{{ old('marca', $vehiculo->marca) }}" class="{{ $errors->has('marca') ? 'error' : '' }}">
                    @error('marca')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="modelo">Modelo</label>
                    <input type="text" id="modelo" name="modelo" value="{{ old('modelo', $vehiculo->modelo) }}" class="{{ $errors->has('modelo') ? 'error' : '' }}">
                    @error('modelo')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="anio">Año</label>
                    <input type="number" id="anio" name="anio" value="{{ old('anio', $vehiculo->anio) }}" class="{{ $errors->has('anio') ? 'error' : '' }}" min="1900">
                    @error('anio')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="placa">Placa</label>
                    <input type="text" id="placa" name="placa" value="{{ old('placa', $vehiculo->placa) }}" class="{{ $errors->has('placa') ? 'error' : '' }}">
                    @error('placa')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="color">Color</label>
                    <input type="text" id="color" name="color" value="{{ old('color', $vehiculo->color) }}" class="{{ $errors->has('color') ? 'error' : '' }}">
                    @error('color')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kilometraje">Kilometraje</label>
                    <input type="number" id="kilometraje" name="kilometraje" value="{{ old('kilometraje', $vehiculo->kilometraje) }}" class="{{ $errors->has('kilometraje') ? 'error' : '' }}" min="0">
                    @error('kilometraje')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Actualizar Vehículo</button>
                    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
