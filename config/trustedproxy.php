<?php

// Se o site estiver atrás de um intermediário (Cloudflare, balanceador), todos os pedidos parecem
// vir do mesmo IP e os visitantes partilhariam os limites de pedidos. Nesse caso, pôr aqui os IP dele.
return [
    'proxies' => env('TRUSTED_PROXIES'),
];
