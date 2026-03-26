<h1>Editar Usuario</h1>

<form action="{{ route('usuarios.update', $usuario) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $usuario->nombre }}" required>
    <br><br>

    <input type="email" name="email" value="{{ $usuario->email }}" required>
    <br><br>

    <button type="submit">Actualizar</button>
</form>