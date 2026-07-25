document.addEventListener('DOMContentLoaded', () => {
    const ADMIN_USER = 'admin';
    const ADMIN_PASS = '12345'; 
    const CURRENT_PAGE = window.location.pathname.split("/").pop();

    let usuariosRegistrados = JSON.parse(localStorage.getItem('usuarios')) || {};
    
    if (!usuariosRegistrados[ADMIN_USER] || usuariosRegistrados[ADMIN_USER] !== ADMIN_PASS) {
        usuariosRegistrados[ADMIN_USER] = ADMIN_PASS;
        localStorage.setItem('usuarios', JSON.stringify(usuariosRegistrados));
    }
    
    const formLogin = document.getElementById('formLogin');
    const loginUsuarioInput = document.getElementById('loginUsuario');
    const loginClaveInput = document.getElementById('loginClave');
    const mensajeLogin = document.getElementById('mensajeLogin');
    const verLoginClave = document.getElementById('verLoginClave');
    const registroLoginSection = document.getElementById('registroLogin');
    const mostrarRegistroLink = document.getElementById('mostrarRegistro');
    const mostrarLoginLink = document.getElementById('mostrarLogin');
    const loginContainer = document.getElementById('loginContainer');
    const registroContainer = document.getElementById('registroContainer');
    const formRegistro = document.getElementById('formRegistro');
    const verClave = document.getElementById('verClave');
    const registroClaveInput = document.getElementById('registroClave');

    const linkProductos = document.getElementById('linkProductos');
    const linkZonaPrivada = document.getElementById('linkZonaPrivada');
    const linkHistoria = document.getElementById('linkHistoria'); 
    const zonaPrivadaSection = document.getElementById('zonaPrivada');
    const cerrarSesionMenu = document.getElementById('cerrarSesionMenu');

    const conoce = document.getElementById('conoce'); 
    const encuentro = document.getElementById('encuentro');
    const creditos = document.getElementById('creditos');

    const listaUsuariosUL = document.getElementById('listaUsuarios');
    const crearUsuarioBtn = document.getElementById('crearUsuario');
    const nuevoUsuarioInput = document.getElementById('nuevoUsuario');
    const nuevaClaveInput = document.getElementById('nuevaClave');
    
    function mostrarAdminPanel() {
        if (registroLoginSection) registroLoginSection.style.display = 'none';
        if (linkProductos) linkProductos.style.display = 'inline';
        if (linkHistoria) linkHistoria.style.display = 'inline';
        if (linkZonaPrivada) linkZonaPrivada.style.display = 'inline';
        if (zonaPrivadaSection) zonaPrivadaSection.style.display = 'block';
        if (cerrarSesionMenu) cerrarSesionMenu.style.display = 'inline';
        if (conoce) conoce.style.display = 'block';
        if (encuentro) encuentro.style.display = 'block';
        if (creditos) creditos.style.display = 'block';
        if (listaUsuariosUL) actualizarListaUsuarios();
    }

    function mostrarUserPanel() {
        if (registroLoginSection) registroLoginSection.style.display = 'none';
        if (linkProductos) linkProductos.style.display = 'inline';
        if (linkHistoria) linkHistoria.style.display = 'inline';
        if (linkZonaPrivada) linkZonaPrivada.style.display = 'none';
        if (zonaPrivadaSection) zonaPrivadaSection.style.display = 'none';
        if (cerrarSesionMenu) cerrarSesionMenu.style.display = 'inline';
        if (conoce) conoce.style.display = 'block';
        if (encuentro) encuentro.style.display = 'block';
        if (creditos) creditos.style.display = 'block';
    }

    function ocultarPaneles() {
        if (registroLoginSection) registroLoginSection.style.display = 'block';
        if (linkProductos) linkProductos.style.display = 'none';
        if (linkHistoria) linkHistoria.style.display = 'none';
        if (linkZonaPrivada) linkZonaPrivada.style.display = 'none';
        if (zonaPrivadaSection) zonaPrivadaSection.style.display = 'none';
        if (cerrarSesionMenu) cerrarSesionMenu.style.display = 'none';
        if (conoce) conoce.style.display = 'none';
        if (encuentro) encuentro.style.display = 'none';
        if (creditos) creditos.style.display = 'none';
    }

    function configurarInterfazInicial() {
        const sesionActiva = localStorage.getItem('sesionActiva');

        if (CURRENT_PAGE === 'maracuchos-inicio.html' || CURRENT_PAGE === '') {
            if (sesionActiva === ADMIN_USER) {
                mostrarAdminPanel();
            } else if (sesionActiva) {
                mostrarUserPanel();
            } else {
                ocultarPaneles();
            }
        }
    }

    configurarInterfazInicial();

    function actualizarListaUsuarios() {
        if (!listaUsuariosUL) return;
        listaUsuariosUL.innerHTML = '';
        const currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};
        const usuariosArray = Object.entries(currentUsers);
        
        if (usuariosArray.length === 0) {
            listaUsuariosUL.innerHTML = '<li>No hay usuarios registrados.</li>';
            return;
        }

        usuariosArray.forEach(([user, pass]) => {
            const li = document.createElement('li');
            li.className = 'usuario-item'; 

            const infoSpan = document.createElement('span');
            infoSpan.textContent = `Usuario: ${user} | Clave: ${user === ADMIN_USER ? '********' : pass}`;
            li.appendChild(infoSpan);

            if (user !== ADMIN_USER) {
                const btnModificar = document.createElement('button');
                btnModificar.textContent = 'Modificar Clave';
                btnModificar.className = 'btn btn-inline btn-modificar';
                btnModificar.addEventListener('click', () => modificarClaveEnLinea(user));
                li.appendChild(btnModificar);

                const btnBorrar = document.createElement('button');
                btnBorrar.textContent = 'Borrar';
                btnBorrar.className = 'btn btn-inline btn-borrar';
                btnBorrar.addEventListener('click', () => eliminarUsuarioEnLinea(user));
                li.appendChild(btnBorrar);
            }
            
            listaUsuariosUL.appendChild(li);
        });
    }

    function modificarClaveEnLinea(user) {
        const newPass = prompt(`Ingrese la nueva contraseña para el usuario ${user}:`);
        
        if (newPass && newPass.length >= 4) {
            let currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};
            currentUsers[user] = newPass;
            localStorage.setItem('usuarios', JSON.stringify(currentUsers));
            alert(`Contraseña de ${user} modificada con éxito.`);
            actualizarListaUsuarios();
        } else if (newPass !== null) {
            alert('Error: La nueva contraseña debe tener al menos 4 caracteres.');
        }
    }

    function eliminarUsuarioEnLinea(user) {
        if (user === ADMIN_USER) {
            alert('¡ADVERTENCIA!: No se puede eliminar al administrador principal.');
            return;
        }

        if (confirm(`¿Está seguro de que desea eliminar al usuario ${user}? Esta acción es permanente.`)) {
            let currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};
            delete currentUsers[user];
            localStorage.setItem('usuarios', JSON.stringify(currentUsers));
            alert(`Usuario ${user} eliminado correctamente.`);
            actualizarListaUsuarios();
        }
    }

    if (formLogin) {
        formLogin.addEventListener('submit', (e) => {
            e.preventDefault();
            const usuario = loginUsuarioInput.value.trim();
            const clave = loginClaveInput.value.trim();
            const currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};

            if (currentUsers[usuario] && currentUsers[usuario] === clave) {
                mensajeLogin.textContent = `¡Bienvenido ${usuario}!`;
                mensajeLogin.style.color = 'green';
                localStorage.setItem('sesionActiva', usuario);
                window.location.href = 'maracuchos-inicio.html';
            } else {
                mensajeLogin.textContent = 'Usuario o contraseña incorrectos.';
                mensajeLogin.style.color = 'red';
            }
        });
    }

    if (cerrarSesionMenu) {
        cerrarSesionMenu.addEventListener('click', () => {
            localStorage.removeItem('sesionActiva');
            window.location.href = 'maracuchos-inicio.html';
        });
    }

    if (mostrarRegistroLink) {
        mostrarRegistroLink.addEventListener('click', () => {
            loginContainer.style.display = 'none';
            registroContainer.style.display = 'block';
        });
    }

    if (mostrarLoginLink) {
        mostrarLoginLink.addEventListener('click', () => {
            loginContainer.style.display = 'block';
            registroContainer.style.display = 'none';
        });
    }

    if (formRegistro) {
        formRegistro.addEventListener('submit', (e) => {
            e.preventDefault();
            const usuario = document.getElementById('usuario').value.trim();
            const clave = document.getElementById('clave').value.trim();
            const mensajeRegistro = document.getElementById('mensajeRegistro');

            if (usuario.length < 3 || clave.length < 4) {
                mensajeRegistro.textContent = 'El usuario debe tener al menos 3 caracteres y la clave 4.';
                mensajeRegistro.style.color = 'red';
                return;
            }

            let currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};
            if (currentUsers[usuario]) {
                mensajeRegistro.textContent = 'El nombre de usuario ya existe.';
                mensajeRegistro.style.color = 'red';
            } else {
                currentUsers[usuario] = clave;
                localStorage.setItem('usuarios', JSON.stringify(currentUsers));
                mensajeRegistro.textContent = `Usuario ${usuario} registrado con éxito.`;
                mensajeRegistro.style.color = 'green';
                formRegistro.reset();
                setTimeout(() => {
                    mostrarLoginLink.click();
                    mensajeRegistro.textContent = '';
                }, 1500);
            }
        });
    }

    if (crearUsuarioBtn) {
        crearUsuarioBtn.addEventListener('click', () => {
            const user = nuevoUsuarioInput.value.trim();
            const pass = nuevaClaveInput.value.trim();
            
            if (user && pass && user !== ADMIN_USER) {
                let currentUsers = JSON.parse(localStorage.getItem('usuarios')) || {};
                currentUsers[user] = pass;
                localStorage.setItem('usuarios', JSON.stringify(currentUsers));
                alert(`Usuario ${user} creado/actualizado.`);
                nuevoUsuarioInput.value = '';
                nuevaClaveInput.value = '';
                actualizarListaUsuarios();
            } else {
                alert('Ingrese usuario/clave válidos y no use el nombre de administrador.');
            }
        });
    }
    
    function togglePasswordVisibility(checkbox, passwordInput) {
        if (checkbox && passwordInput) {
            checkbox.addEventListener('change', () => {
                passwordInput.type = checkbox.checked ? 'text' : 'password';
            });
        }
    }

    togglePasswordVisibility(verLoginClave, loginClaveInput);
    togglePasswordVisibility(verClave, registroClaveInput);
});
