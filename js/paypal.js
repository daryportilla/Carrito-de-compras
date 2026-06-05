paypal.Buttons({
  createOrder: function(data, actions) {
    return actions.order.create({
      purchase_units: [{
        amount: {
          value: document.getElementById("total").textContent
        }
      }]
    });
  },
  onApprove: function(data, actions) {
    return actions.order.capture().then(function(details) {
      alert("Pago realizado por: " + details.payer.name.given_name);

      fetch("php/procesar.php", { // Enviar carrito al backend
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ carrito, total })
      })
      .then(res => res.text())
      .then(msg => alert(msg));
    });
  },
  onCancel: function () {
    alert("Pago cancelado");
  },
  onError: function (err) {
    console.error(err);
    alert("Ocurrió un error en el pago");
  }
}).render('#paypal-button-container');
