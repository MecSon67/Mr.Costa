


console.log('Script do Mr. Costa carregado com sucesso!');


function abrirModal(imagem, nome, descricao, preco, ibu = '', abv = '') {
    const modal = document.getElementById('modalProduto');
    
    document.getElementById('modalImg').src = imagem;
    document.getElementById('modalNome').innerText = nome;
    document.getElementById('modalDesc').innerText = descricao;
    document.getElementById('modalPreco').innerText = "R$ " + preco;

    
    const badgesContainer = document.getElementById('modalBadges');
    const ibuElem = document.getElementById('modalIBU');
    const abvElem = document.getElementById('modalABV');

   
    if (ibu || abv) {
        badgesContainer.style.display = 'flex';
        
        if (ibu) {
            ibuElem.style.display = 'inline-block';
            ibuElem.innerText = 'IBU: ' + ibu;
        } else {
            ibuElem.style.display = 'none';
        }

        if (abv) {
            abvElem.style.display = 'inline-block';
            abvElem.innerText = 'ABV: ' + abv + '%';
        } else {
            abvElem.style.display = 'none';
        }
    } else {
        
        badgesContainer.style.display = 'none';
    }

    modal.style.display = 'flex';
}



function filtrar(categoria, botaoClicado) {
    
    const botoes = document.querySelectorAll('.filter-btn');
    botoes.forEach(btn => btn.classList.remove('active'));
    
    
    botaoClicado.classList.add('active');

    
    const itens = document.querySelectorAll('.menu-item');

    itens.forEach(item => {
        
        const itemCategoria = item.getAttribute('data-category');

        if (categoria === 'todos') {
            
            item.style.display = 'flex';
        } else {
            
            if (itemCategoria === categoria) {
                item.style.display = 'flex';
                
                item.style.animation = 'fadeIn 0.5s';
            } else {
                item.style.display = 'none';
            }
        }
    });
}

