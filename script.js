function focarEdicao(id) {
    const el = document.getElementById('tarefa-' + id);
    el.focus();
    
    const range = document.createRange();
    const sel = window.getSelection();
    range.selectNodeContents(el);
    range.collapse(false);
    sel.removeAllRanges();
    sel.addRange(range);
}

function salvarNoServidor(id, novoTexto) {
    let dados = new FormData();
    dados.append('acao', 'atualizar_rapido');
    dados.append('id', id);
    dados.append('texto', novoTexto);

    fetch('logica.php', { method: 'POST', body: dados })
    .then(res => res.text())
    .then(res => { 
        if(res.trim() === "sucesso") console.log("Tarefa " + id + " salva!"); 
    });
}