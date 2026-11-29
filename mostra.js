function mostraPro(opcao) {
    var container = opcao.parentElement;
    var popup = container.querySelector(".popup");
    
    if (popup) {
        if(popup.style.display==="none") {
            popup.style.display="block";
        } 
    }
}

function cancelar(btnCancelar) {
    var popup = btnCancelar.closest(".popup");
    
    if (popup) {
        popup.style.display = "none";
    }
}
