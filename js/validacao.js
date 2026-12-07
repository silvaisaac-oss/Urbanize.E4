const formulario = document.getElementById("formContato");
const campos = {
  nome: document.getElementById("nome"),
  email: document.getElementById("email"),
  telefone: document.getElementById("telefone"),
  assunto: document.getElementById("assunto"),
  mensagem: document.getElementById("mensagem")
};
const mensagemSucesso = document.getElementById("mensagemSucesso");

function validarCampo(campo) {
  const valor = campo.value.trim();
  let valido = valor.length > 0;

  if (campo.id === "email" && valido) {
    const formatoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    valido = formatoEmail.test(valor);
  }

  if (campo.id === "telefone" && valido) {
    const numeros = valor.replace(/\D/g, "");
    valido = numeros.length === 10 || numeros.length === 11;
  }

  campo.classList.toggle("is-valid", valido);
  campo.classList.toggle("is-invalid", !valido);
  return valido;
}

formulario.addEventListener("submit", function (evento) {
  evento.preventDefault();
  mensagemSucesso.classList.add("d-none");

  let formularioValido = true;
  Object.values(campos).forEach(function (campo) {
    if (!validarCampo(campo)) {
      formularioValido = false;
    }
  });

  if (formularioValido) {
    mensagemSucesso.classList.remove("d-none");
  } else {
    const primeiroCampoInvalido = formulario.querySelector(".is-invalid");
    if (primeiroCampoInvalido) primeiroCampoInvalido.focus();
  }
});

Object.values(campos).forEach(function (campo) {
  campo.addEventListener("input", function () {
    if (campo.classList.contains("is-invalid") || campo.classList.contains("is-valid")) {
      validarCampo(campo);
    }
    mensagemSucesso.classList.add("d-none");
  });
  campo.addEventListener("change", function () {
    if (campo.classList.contains("is-invalid") || campo.classList.contains("is-valid")) {
      validarCampo(campo);
    }
  });
});

formulario.addEventListener("reset", function () {
  window.setTimeout(function () {
    Object.values(campos).forEach(function (campo) {
      campo.classList.remove("is-valid", "is-invalid");
    });
    mensagemSucesso.classList.add("d-none");
  }, 0);
});
