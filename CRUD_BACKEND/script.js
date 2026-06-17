// Validação simples no client antes de enviar o formulário
function validarFormulario(form) {
    const nome      = form.nome.value.trim();
    const descricao = form.descricao.value.trim();
    const categoria = form.categoria.value.trim();
    const qtd       = parseInt(form.quantidade.value, 10);
    const preco     = parseFloat(form.preco.value);

    if (!nome || !descricao || !categoria) {
        alert('Preencha nome, descrição e categoria.');
        return false;
    }
    if (isNaN(qtd) || qtd < 0) {
        alert('Quantidade deve ser 0 ou maior.');
        return false;
    }
    if (isNaN(preco) || preco < 0) {
        alert('Preço deve ser 0 ou maior.');
        return false;
    }
    return true;
}
