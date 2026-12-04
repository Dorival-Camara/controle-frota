const formulario_busca = document.querySelector(".formulario_busca");
const campo_origem = document.querySelector("#busca_origem");
const campo_destino = document.querySelector("#busca_destino");
const campo_data = document.querySelector("#busca_data");
const cartoes_voo = document.querySelectorAll(".cartao_voo");
const contador_voos = document.querySelector(".contador_voos");
const sem_resultado = document.querySelector(".sem_resultado");
const secao_viagens = document.querySelector("#viagens");

function filtrar_voos() {
    let encontrados = 0;

    cartoes_voo.forEach(function (cartao) {
        let mostrar = true;

        if (campo_origem.value != "" && cartao.dataset.origem != campo_origem.value) {
            mostrar = false;
        }

        if (campo_destino.value != "" && cartao.dataset.destino != campo_destino.value) {
            mostrar = false;
        }

        if (campo_data.value != "" && cartao.dataset.dia != campo_data.value) {
            mostrar = false;
        }

        if (mostrar) {
            cartao.classList.remove("voo_escondido");
            encontrados++;
        } else {
            cartao.classList.add("voo_escondido");
        }
    });

    if (encontrados == 1) {
        contador_voos.textContent = "1 voo encontrado";
    } else {
        contador_voos.textContent = encontrados + " voos encontrados";
    }

    if (encontrados == 0 && cartoes_voo.length > 0) {
        sem_resultado.classList.add("mostrar_aviso");
    } else {
        sem_resultado.classList.remove("mostrar_aviso");
    }
}

if (formulario_busca) {
    formulario_busca.addEventListener("submit", function (evento) {
        evento.preventDefault();
        filtrar_voos();
        secao_viagens.scrollIntoView({ behavior: "smooth" });
    });

    formulario_busca.addEventListener("reset", function () {
        setTimeout(filtrar_voos, 0);
    });

    document.querySelectorAll(".cartao_destino").forEach(function (cartao) {
        cartao.addEventListener("click", function (evento) {
            evento.preventDefault();
            campo_origem.value = "";
            campo_data.value = "";
            campo_destino.value = cartao.dataset.destino;
            filtrar_voos();
            secao_viagens.scrollIntoView({ behavior: "smooth" });
        });
    });
}
