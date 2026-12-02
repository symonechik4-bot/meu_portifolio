//verifica se o arquivo JavaScript foi corregado corretamente no HTML
console.log("Arquivo JavaScript conectado com sucesso!")

// Exemplo: Alerta de boas-vindas ao carregar a página
window.onload = function() {
    alert("Bem-vindo ao portfólio de SIMONE SILVA!");
};


// ===================================================
// FUNCIONALIDADE 1: MODO ESCURO (DARK MODE)
// ===================================================

// localizar o botão pelo ID
const botaoTema = document.getElementById("botao-tema");

// verificar se o botão existe 
if (botaoTema) {

// Adiciona um evento de clique ao botão
    botaoTema.addEventListener("click", function() {

// Seleciona o corpo (body) da página
    const corpoPagina = document.body;

// Selecinar o título do cabeçalho
    const tituloheader = document.querySelector("header h1");

// Selecionar os links do menu
    const linksheader = document.querySelectorAll("header nav a");

// Selecionar os títulos do conteúdo
    const titulosConteudo = document.querySelectorAll("main h1, main h2, main h3, section h2, .conteudo h2");

// Seleciona textos
    const textosConteudo = document.querySelectorAll("p, span");

// Selecione os itens de tecnologia
    const itensTecnologia = document.querySelectorAll(".tech-item");

// verificar se o modo esuro está ativo
// Se o fundo atual for claro, muda para escuro. Se for escuro, volta para o claro.

    if (corpoPagina.style.backgroundColor === "rgb(26, 37, 47)" 
||
        corpoPagina.style.backgroundColor === "#1a252f") {

// Voltar para o  modo claro (cores originais)
    corpoPagina.style.backgroundColor = "#dd91b7";
    corpoPagina.style.color = "#333333";

// alterar o texto do botão
    botaoTema.textContent = "Alterar Modo Escuro";

// Restaura as cores originais
    if (tituloheader) 
        tituloheader.style.color = "";
    linksheader.forEach(link => link.style.color = "");
    titulosConteudo.forEach(titulo => titulo.style.color = "");
    textosConteudo.forEach(texto => texto.style.color = "");
    itensTecnologia.forEach(item => item.style.color = "");

    } else {
// ativar (Modo Escuro)
        corpoPagina.style.backgroundColor = "#1a252f";
        corpoPagina.style.color = "#566f79";
    
// altera o texto do botão
        botaoTema.textContent = "Alterar Modo Claro";

// cabeçalho
        if (tituloheader) 
            tituloheader.style.color = "#635353";
        linksheader.forEach(link => link.style.color = "#ffffff");

// conteúdo
        titulosConteudo.forEach(titulo => titulo.style.color = "#1a252f");
        textosConteudo.forEach(texto => texto.style.color = "#333333");
        itensTecnologia.forEach(item => item.style.color = "#333333");
    }
});
}

// ===========================================
// FUNCIONALIDADE 2: EFEITO NAS TECNOLOGIAS
// ===========================================

// Seleciona TODOS os elementos da lista que possuem a classe "tech-item"
const itensTecnologia = document.querySelectorAll(".tech-item");

// Como são vários itens, usamos o 'forEach' (para cada) para aplicar o efeito em um por um
itensTecnologia.forEach(function(item) {

    // Evento: Quando o ponteiro do mouse entra no item
    item.addEventListener("mouseenter", function() {
        item.style.color = "#f084ce";
        item.style.fontWeight = "bold";
        item.style.cursor = "pointer";
    });

    // Evento: Quando o mouse sai do item (restaura o padrão)
    item.addEventListener("mouseleave", function() {
        const corpoPagina = document.body;

    if (corpoPagina.style.backgroundColor === "rgb(26, 37, 47)" 
    || corpoPagina.style.backgroundColor === "#1a252f") {
        item.style.color = "#333333";

    } else {
        item.style.color = "";
    }
        item.style.fontWeight = "normal";
    });
});

// ===========================================
// FUNCIONALIDADE 3: CONTADOR DE CLIQUES SECRETO
// ===========================================

// Seleciona o título principal (SIMONE SILVA) dentro do cabeçalho
    const tituloNome = document.querySelector("header h1");
    let cliques = 0;

// Verifica se o título existe
    if (tituloNome) {
        tituloNome.addEventListener("click", function() {
        cliques = cliques + 1;

// Se o usuário clicar 5 vezes, exibe uma mensagem secreta
    if (cliques === 5) {
        alert("Parabéns! Você encontrou o Easter Egg do portfólio! ");
        cliques = 0;
    }
    });
}