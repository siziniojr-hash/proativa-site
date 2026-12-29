<?php
declare(strict_types=1);

$english = ($_GET['lang'] ?? '') === 'en';
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

function respond(int $status, bool $english, string $pt, string $en): never {
    http_response_code($status);
    $message = $english ? $en : $pt;
    $page = $english ? 'en-contact.html' : 'contato.html';
    $back = $english ? 'Back to contact' : 'Voltar ao contato';
    echo '<!doctype html><html lang="' . ($english ? 'en-US' : 'pt-BR') . '"><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>Proativa</title><link rel="stylesheet" href="abertura.css">'
        . '<main><h2>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</h2>'
        . '<p><a style="color:#d6b77c" href="' . $page . '">' . $back . '</a></p></main></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, $english, 'Use o formulário de contato.', 'Please use the contact form.');
}
$fields = $english
    ? ['Full name', 'Company', 'Work email', 'Business phone', 'Solution of interest', 'Preferred engagement model', 'Project context']
    : ['Nome completo', 'Empresa', 'E-mail corporativo', 'Telefone corporativo', 'Solução de interesse', 'Modalidade de interesse', 'Contexto do projeto'];
$values = [];
foreach ($fields as $i => $label) {
    $raw = $_POST[str_replace(' ', '_', $label)] ?? '';
    if (!is_string($raw) || strlen($raw) > ($i === 6 ? 5000 : 254) || str_contains($raw, "\0")) {
        respond(422, $english, 'Confira os campos do formulário.', 'Please check the form fields.');
    }
    $values[] = trim($raw);
    if ($i !== 3 && $values[$i] === '') {
        respond(422, $english, 'Preencha os campos obrigatórios.', 'Please complete the required fields.');
    }
}
$email = $values[2];
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email)) {
    respond(422, $english, 'Informe um e-mail válido.', 'Please enter a valid email address.');
}
$body = [];
foreach ($fields as $i => $label) {
    $body[] = $label . ': ' . $values[$i];
}
$headers = [
    'From' => 'Proativa <contato@proativacred.com.br>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$sent = function_exists('mail') && @mail(
    'contato@proativacred.com.br',
    $english ? 'Proativa website inquiry' : 'Contato pelo site Proativa',
    implode("\r\n", $body),
    $headers
);
if (!$sent) {
    respond(503, $english, 'O envio está temporariamente indisponível. Escreva para contato@proativacred.com.br.', 'Sending is temporarily unavailable. Please email contato@proativacred.com.br.');
}
respond(200, $english, 'Mensagem encaminhada à Proativa.', 'Your message has been submitted to Proativa.');

