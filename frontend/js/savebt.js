
// Claude made
document.querySelectorAll('.info button').forEach(botao => {
    botao.addEventListener('click', () => {
        const estaAtivo = botao.classList.toggle('ativo');
        botao.setAttribute('aria-pressed', estaAtivo);

        const icone = botao.querySelector('.bi');
        icone.classList.toggle('bi-bookmark', !estaAtivo);
        icone.classList.toggle('bi-bookmark-fill', estaAtivo);
    });
});