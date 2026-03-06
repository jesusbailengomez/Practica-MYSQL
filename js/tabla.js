document.addEventListener("DOMContentLoaded", () => {

    let users = [
        { id: 1, nombre: "Ana", apellidos: "Perez", telefono: "666333555", email: "ana@email.com", sexo: "Mujer" },
        { id: 2, nombre: "Carlos", apellidos: "Gomez", telefono: "677888999", email: "carlos@email.com", sexo: "Hombre" },
        { id: 3, nombre: "Laura", apellidos: "Martinez", telefono: "611222333", email: "laura@email.com", sexo: "Mujer" },
        { id: 4, nombre: "Javier", apellidos: "Ruiz", telefono: "699444777", email: "javier@email.com", sexo: "Hombre" }
    ];


    const filtro = document.getElementById("filtro");

    const tbody = document.getElementById("usuariosTabla");

    function pintarTabla() {
        const texto = filtro.value.toLowerCase();
        tbody.innerHTML = "";

        let usersAMostrar;

        if (texto.length < 3) {
            
            usersAMostrar = users;
        } else {
            
            usersAMostrar = users.filter(
                user => user.nombre.toLowerCase().includes(texto) || user.apellidos.toLowerCase().includes(texto)
            );
        }

        usersAMostrar.forEach(user => {
            const fila = document.createElement("tr");

            fila.innerHTML = `
                <td>
                    <button class="btn-eliminar" data-id="${user.id}">X</button>
                </td>
                <td>${user.nombre}</td>
                <td>${user.apellidos}</td>
                <td>${user.telefono}</td>
                <td>${user.email}</td>
                <td>${user.sexo}</td>
            `;

            tbody.appendChild(fila);
        });
    }


    filtro.addEventListener("input", pintarTabla);

    document.addEventListener("click", e => {
        if (e.target.classList.contains("btn-eliminar")) {
            const id = Number(e.target.dataset.id);
            users = users.filter(user => user.id !== id);
            pintarTabla();
        }
    });

    

    pintarTabla();
});


