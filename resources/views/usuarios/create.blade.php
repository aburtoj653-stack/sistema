<h1>Nuevo Usuario</h1>

<form action="{{ route('usuarios.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" required>
    <br><br>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <button type="submit">Guardar</button>
</form>