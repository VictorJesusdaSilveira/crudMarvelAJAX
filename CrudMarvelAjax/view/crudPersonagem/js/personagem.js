const selArquiInimigo = document.querySelector("#selArquiInimigo");

listarPersonagensAssinc();

function listarPersonagensAssinc() {

    selArquiInimigo.innerHTML = "";

    criarOpcao(0, "Nenhum");

    const url = "../../api/listar_personagens.php";

    let xhttp = new XMLHttpRequest();

    xhttp.open("GET", url);

    xhttp.onload = function () {

        let json = xhttp.responseText;

        let personagens = JSON.parse(json);

        personagens.forEach(p => {

            criarOpcao(p.id, p.nome);

        });

    }

    xhttp.send();
}

function criarOpcao(id, descricao) {

    let option = document.createElement("option");

    option.value = id;
    option.innerHTML = descricao;

    selArquiInimigo.appendChild(option);
}

function buscarPersonagem() {

    const id = selArquiInimigo.value;

    const divCard = document.querySelector("#divPersonagem");

    if (id == 0) {

        divCard.style.display = "none";

        return;

    }

    const url = "../../api/buscar_personagem.php?id=" + id;

    let xhttp = new XMLHttpRequest();

    xhttp.open("GET", url);

    xhttp.onload = function () {

        let json = xhttp.responseText;

        let personagem = JSON.parse(json);

        if (personagem != null) {

            document.querySelector("#nomeCard").innerHTML = personagem.nome;

            document.querySelector("#imagemCard").src = personagem.url;

            document.querySelector("#poderCard").innerHTML = personagem.poder;

            document.querySelector("#tipoCard").innerHTML = personagem.tipo;

            document.querySelector("#filmeCard").innerHTML = personagem.filme;

            divCard.style.display = "block";

        }

    }

    xhttp.send();

}
