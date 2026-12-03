const sem_movimento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

const caracteres_letreiro = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

function sortear_caractere() {
    const posicao = Math.floor(Math.random() * caracteres_letreiro.length);
    return caracteres_letreiro[posicao];
}

function virar_plaquinha(plaquinha) {
    plaquinha.animate(
        [
            { transform: "rotateX(0deg)" },
            { transform: "rotateX(-80deg)", filter: "brightness(1.6)" },
            { transform: "rotateX(0deg)" }
        ],
        { duration: 90, easing: "ease-out" }
    );
}

function girar_plaquinha(plaquinha, caractere_final, voltas, atraso) {
    let volta = 0;

    setTimeout(function () {
        const intervalo = setInterval(function () {
            volta++;

            if (volta >= voltas) {
                plaquinha.textContent = caractere_final;
                plaquinha.classList.add("plaquinha_parada");
                clearInterval(intervalo);
            } else {
                plaquinha.textContent = sortear_caractere();
            }

            virar_plaquinha(plaquinha);
        }, 65);
    }, atraso);
}

function montar_letreiros() {
    const linhas = document.querySelectorAll(".quadro_voos tr");

    linhas.forEach(function (linha, numero_linha) {
        let coluna = 0;

        linha.querySelectorAll(".letreiro").forEach(function (letreiro) {
            const texto = letreiro.textContent.trim();
            letreiro.textContent = "";

            const texto_leitor = document.createElement("span");
            texto_leitor.className = "texto_leitor";
            texto_leitor.textContent = texto;
            letreiro.appendChild(texto_leitor);

            for (const caractere of texto) {
                const plaquinha = document.createElement("span");
                plaquinha.className = "plaquinha";
                plaquinha.setAttribute("aria-hidden", "true");
                letreiro.appendChild(plaquinha);

                if (caractere === " ") {
                    plaquinha.classList.add("plaquinha_vazia");
                    plaquinha.textContent = "\u00a0";
                    continue;
                }

                if (sem_movimento) {
                    plaquinha.textContent = caractere;
                    plaquinha.classList.add("plaquinha_parada");
                    continue;
                }

                plaquinha.textContent = "\u00a0";
                girar_plaquinha(plaquinha, caractere, 5 + Math.floor(Math.random() * 5) + Math.floor(coluna / 3), numero_linha * 120 + coluna * 18);
                coluna++;
            }
        });
    });
}

function contar_numeros() {
    document.querySelectorAll(".numero_cartao").forEach(function (numero) {
        const valor_final = parseInt(numero.textContent.replace(/\D/g, ""), 10);

        if (isNaN(valor_final) || sem_movimento) {
            return;
        }

        const duracao = 1400;
        const inicio = performance.now();

        function passo(agora) {
            const progresso = Math.min((agora - inicio) / duracao, 1);
            const suavizado = 1 - Math.pow(1 - progresso, 3);
            numero.textContent = Math.round(valor_final * suavizado).toLocaleString("pt-BR");

            if (progresso < 1) {
                requestAnimationFrame(passo);
            }
        }

        numero.textContent = "0";
        requestAnimationFrame(passo);
    });
}

function iniciar_relogio() {
    const relogio = document.querySelector(".relogio_painel");

    if (!relogio) {
        return;
    }

    function atualizar() {
        const agora = new Date();
        const horas = String(agora.getHours()).padStart(2, "0");
        const minutos = String(agora.getMinutes()).padStart(2, "0");
        relogio.textContent = horas + ":" + minutos;
    }

    atualizar();
    setInterval(atualizar, 1000);
}

function montar_faixa_avisos() {
    const trilho = document.querySelector(".trilho_avisos");

    if (!trilho) {
        return;
    }

    const grupo = trilho.querySelector(".grupo_avisos");
    const copia = grupo.cloneNode(true);
    copia.setAttribute("aria-hidden", "true");
    trilho.appendChild(copia);
}

montar_letreiros();
contar_numeros();
iniciar_relogio();
montar_faixa_avisos();
