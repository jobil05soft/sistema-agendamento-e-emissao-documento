<?php

namespace core\classes;

use DateTime;
use Exception;

class Store
{

    // ===========================================================
    public static function Layout($estruturas, $dados = null)
    {

        // verifica se estruturas é um array
        if (!is_array($estruturas)) {
            throw new Exception("Coleção de estruturas inválida");
        }

        // variáveis
        if (!empty($dados) && is_array($dados)) {
            extract($dados);
        }

        // apresentar as views da aplicação
        foreach ($estruturas as $estrutura) {
            include("../core/views/$estrutura.php");
        }
    }

    // ===========================================================
    public static function Layout_admin($estruturas, $dados = null)
    {

        // verifica se estruturas é um array
        if (!is_array($estruturas)) {
            throw new Exception("Coleção de estruturas inválida");
        }

        // variáveis
        if (!empty($dados) && is_array($dados)) {
            extract($dados);
        }

        // apresentar as views da aplicação
        foreach ($estruturas as $estrutura) {
            include("../../core/views/$estrutura.php");
        }
    }

    // ===========================================================
    public static function clienteLogado()
    {

        // verifica se existe um cliente com sessao
        return isset($_SESSION['cliente']);
    }

    // ===========================================================
    public static function adminLogado()
    {

        // verifica se existe um admin com sessao
        return isset($_SESSION['admin']);
    }

    // ===========================================================
    public static function criarHash($num_caracteres = 12)
    {

        // criar hashes
        $chars = '01234567890123456789abcdefghijklmnopqrstuwxyzabcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZABCDEFGHIJKLMNOPQRSTUWXYZ';
        return substr(str_shuffle($chars), 0, $num_caracteres);
    }

    // ===========================================================
    public static function redirect($rota = '', $admin = false)
    {

        // faz o redirecionamento para a URL desejada (rota)
        if (!$admin) {
            header("Location: " . BASE_URL . "?a=$rota");
        } else {
            header("Location: " . BASE_URL . "/admin?a=$rota");
        }
    }

    // ===========================================================
    public static function gerarCodigo()
    {
        // gerar um código 
        $codigo = "";
        // AZ123456
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codigo .= substr(str_shuffle($chars), 0, 2);
        $codigo .= rand(100000, 999999);
        return $codigo;
    }


    public static function generateRandomCode(int $length, bool $includeLetters = false, bool $includeNumbers = true): string
    {
        if (!$includeLetters && !$includeNumbers) {
            throw new Exception("Você deve incluir pelo menos letras ou números.");
        }

        $characters = '';
        if ($includeLetters) {
            $characters .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZ';
        }
        if ($includeNumbers) {
            $characters .= '0123456789';
        }

        $randomCode = '';
        $maxIndex = strlen($characters) - 1;

        for ($i = 0; $i < $length; $i++) {
            $randomCode .= $characters[random_int(0, $maxIndex)];
        }

        return $randomCode;
    }

    // ===========================================================
    public static function gerarCodigoValidacao()
    {
        // gerar um código
        $codigo = "";
        // 1234567LK1
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $codigo .= rand(100000, 999999);
        $codigo .= substr(str_shuffle($chars), 0, 2);
        $codigo .= rand(1, 9);
        return $codigo;
    }

    // ===========================================================
    // encriptação
    // ===========================================================
    public static function aesEncriptar($valor)
    {
        return bin2hex(openssl_encrypt($valor, 'aes-256-cbc', AES_KEY, OPENSSL_RAW_DATA, AES_IV));
    }

    // ===========================================================
    public static function aesDesencriptar($valor)
    {
        return openssl_decrypt(hex2bin($valor), 'aes-256-cbc', AES_KEY, OPENSSL_RAW_DATA, AES_IV);
    }

    //validar numero
    public static function validar_numero($numero)
    {

        // analise do numero
        if ($numero[0] === '9') {
            // Remover todos os caracteres não numéricos
            $numero = preg_replace('/\D/', '', $numero);

            // Verificar se é um número válido com 9 dígitos que começa com 9
            return strlen($numero) === 9 && $numero[0] === '9';
        } elseif ($numero[0] === '+') {

            return strlen($numero) === 13 && $numero[0] === '+' && $numero[1] === '2' && $numero[2] === '4' && $numero[3] === '4' && $numero[4] === '9';
        } else {

            return false;
        }
    }

    // validar numero do bilhete
    public static function validar_bilhete($numero_bilhete)
    {

        # Defina o padrão para o número do bilhete
        $padrao = '/^\d{9}[A-Z]{2}\d{3}$/';

        # Verifique se o número do bilhete corresponde ao padrão
        if (preg_match($padrao, $numero_bilhete)) {
            return true;
        } else {
            return false;
        }
    }

    // validar data de nascimento
    public static function validar_data_nascimento($data_nascimento)
    {

        // Converte a data de nascimento para um objeto DateTime
        $data_nascimento_obj = DateTime::createFromFormat('Y-m-d', $data_nascimento);

        // Verifica se a data de nascimento é válida
        if (!$data_nascimento_obj) {

            return false;
        }

        // Obtém a data atual
        $data_atual = new DateTime();

        // Calcula a diferença entre as datas
        $intervalo = $data_nascimento_obj->diff($data_atual);
        $diferenca_anos = $intervalo->y;

        // Verifica se a diferença de anos é maior ou igual a 12
        if ($diferenca_anos >= 10) {
            return true;
        } else {
            return false;
        }
    }

    // ===========================================================
    public static function printData($data, $die = true)
    {
        if (is_array($data) || is_object($data)) {
            echo '<pre>';
            print_r($data);
        } else {
            echo '<pre>';
            echo $data;
        }

        if ($die) {
            die('<br>TERMINADO');
        }
    }
}
