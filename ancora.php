add_action('wp_ajax_confirmar_pagamento', 'meu_callback_pagamento');
add_action('wp_ajax_nopriv_confirmar_pagamento', 'meu_callback_pagamento');

function meu_callback_pagamento() {
  // receber $_POST['dados'] e processar no MozPayment
  wp_send_json_success("Pagamento processado com sucesso!");
}