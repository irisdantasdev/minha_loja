document.addEventListener("DOMContentLoaded", () => {
  const inputCPF = document.getElementById("cpf");
  const inputTel = document.getElementById("telefone");
  const form = document.querySelector("form");
  const senha = document.getElementById("senha");
  const confirmaSenha = document.getElementById("confirma_senha");

  inputCPF?.addEventListener("input", (e) => {
    let v = e.target.value.replace(/\D/g, "");
    v = v
      .replace(/(\d{3})(\d)/, "$1.$2")
      .replace(/(\d{3})(\d)/, "$1.$2")
      .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    e.target.value = v;
  });

  inputTel?.addEventListener("input", (e) => {
    let v = e.target.value.replace(/\D/g, "");
    v = v.replace(/^(\d{2})(\d)/g, "($1) $2").replace(/(\d{5})(\d)/, "$1-$2");
    e.target.value = v;
  });

  form?.addEventListener("submit", (e) => {
    if (senha && confirmaSenha && senha.value !== confirmaSenha.value) {
      e.preventDefault();
      alert("As senhas não coincidem!");
      return;
    }

    if (window.location.pathname.includes("perfil.php")) {
      if (!confirm("Deseja salvar as alterações no telefone?"))
        e.preventDefault();
    }
  });
});

const btnSair = document.getElementById("btn-sair");
const overlay = document.getElementById("logout-overlay");
const card = document.getElementById("logout-card");
const btnCancelar = document.getElementById("btn-cancelar");

function abrirModal() {
  overlay.classList.remove("hidden");
  card.classList.remove("hidden");
  document.body.classList.add("blur-content");
}

function fecharModal() {
  overlay.classList.add("hidden");
  card.classList.add("hidden");
  document.body.classList.remove("blur-content");
}

btnSair.addEventListener("click", function (e) {
  e.preventDefault();
  abrirModal();
});

btnCancelar.addEventListener("click", fecharModal);

overlay.addEventListener("click", fecharModal);

document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") fecharModal();
});
