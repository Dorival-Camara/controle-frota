<?php

$perfil_pagina = "Cliente";
$titulo_pagina = "Voos";
include("../../includes/verificar_login.php");
include("../../database/conexao.php");

$mensagem = "";
if (isset($_SESSION['mensagem'])) {
    $mensagem = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);
}

$sql = "SELECT voo.*, origem.codigo_iata AS codigo_origem, origem.cidade AS cidade_origem,
               destino.codigo_iata AS codigo_destino, destino.cidade AS cidade_destino, avioes.capacidade
        FROM voo
        INNER JOIN aeroporto AS origem ON voo.id_origem = origem.id_aeroporto
        INNER JOIN aeroporto AS destino ON voo.id_destino = destino.id_aeroporto
        INNER JOIN avioes ON voo.id_avioes = avioes.id_avioes
        WHERE voo.status_voo = 'Programado'
        AND voo.data_partida >= NOW()
        ORDER BY voo.data_partida";
$resultado = mysqli_query($conexao, $sql);

$voos = array();

while ($voo = mysqli_fetch_assoc($resultado)) {
    $id_voo = $voo['id_voo'];
    $sql = "SELECT COUNT(*) AS total FROM passagem WHERE id_voo = $id_voo AND status_compra != 'Cancelada'";
    $contagem = mysqli_query($conexao, $sql);
    $linha = mysqli_fetch_assoc($contagem);
    $voo['livres'] = $voo['capacidade'] - $linha['total'];
    $voos[] = $voo;
}

$fotos_destinos = array(
    "Recife" => array(
        "foto" => "recife.jpg",
        "estado" => "Pernambuco",
        "texto" => "Pontes sobre o Capibaribe, o casario colorido do Recife Antigo e a praia de Boa Viagem."
    ),
    "São Paulo" => array(
        "foto" => "sao_paulo.jpg",
        "estado" => "São Paulo",
        "texto" => "Museus, teatros e uma gastronomia que reúne cozinhas do mundo inteiro."
    ),
    "Rio de Janeiro" => array(
        "foto" => "rio_de_janeiro.jpg",
        "estado" => "Rio de Janeiro",
        "texto" => "Cristo Redentor, Pão de Açúcar e praias entre o mar e a montanha."
    ),
    "Belo Horizonte" => array(
        "foto" => "belo_horizonte.jpg",
        "estado" => "Minas Gerais",
        "texto" => "O conjunto da Pampulha, a culinária mineira e as serras em volta da capital."
    ),
    "Salvador" => array(
        "foto" => "salvador.jpg",
        "estado" => "Bahia",
        "texto" => "Pelourinho, igrejas barrocas e a cultura afro-baiana diante da Baía de Todos-os-Santos."
    ),
    "Maceió" => array(
        "foto" => "maceio.jpg",
        "estado" => "Alagoas",
        "texto" => "Mar verde-azulado, piscinas naturais e jangadas pela orla."
    ),
    "Brasília" => array(
        "foto" => "brasilia.jpg",
        "estado" => "Distrito Federal",
        "Texto" => "A arquitetura de Niemeyer, o Eixo Monumental e o pôr do sol à beira do Lago Paranoá."
    ),
    "Fortaleza" => array(
        "foto" => "fortaleza.jpg",
        "estado" => "Ceará",
        "Texto" => "Jangadas na Beira-Mar, a Praia de Iracema e as dunas e lagoas do litoral cearense."
    )
);

$destinos = array();
$cidades_origem = array();
$cidades_destino = array();

foreach ($voos as $voo) {
    $cidade = $voo['cidade_destino'];

    $cidades_origem[$voo['cidade_origem']] = $voo['codigo_origem'];
    $cidades_destino[$cidade] = $voo['codigo_destino'];

    if (isset($fotos_destinos[$cidade])) {
        if (!isset($destinos[$cidade])) {
            $destinos[$cidade] = array("quantidade" => 0, "menor_preco" => $voo['preco_voo']);
        }
        $destinos[$cidade]['quantidade']++;
        if ($voo['preco_voo'] < $destinos[$cidade]['menor_preco']) {
            $destinos[$cidade]['menor_preco'] = $voo['preco_voo'];
        }
    }
}

ksort($cidades_origem);
ksort($cidades_destino);

$dias_semana = array("dom", "seg", "ter", "qua", "qui", "sex", "sáb");
$meses = array("", "jan", "fev", "mar", "abr", "mai", "jun", "jul", "ago", "set", "out", "nov", "dez");

include("../../includes/header.php");

?>

<?php if ($mensagem != "") { ?>
    <div class="aviso_sucesso"><?php echo $mensagem; ?></div>
<?php } ?>

<section class="banner_cliente">
    <div class="texto_banner">
        <span class="selo_banner">Jaci Celeste · Linhas aéreas</span>
        <h1 class="titulo_banner">Sua próxima viagem começa aqui!</h1>
        <p class="subtitulo_banner">Encontre seu destino, consulte as viagens disponíveis e prepare-se para embarcar.</p>
        <div class="numeros_banner">
            <span><strong><?php echo count($voos); ?></strong> voos disponíveis</span>
            <span><strong><?php echo count($cidades_destino); ?></strong> destinos</span>
        </div>
    </div>
    <div class="foto_banner" role="img" aria-label="Colagem com paisagens de cidades brasileiras"></div>
</section>

<form class="formulario_busca" id="busca">
    <div class="campo_busca">
        <label for="busca_origem">Origem</label>
        <select id="busca_origem" class="campo">
            <option value="">Todas as cidades</option>
            <?php foreach ($cidades_origem as $cidade => $codigo) { ?>
                <option value="<?php echo htmlspecialchars($cidade); ?>"><?php echo htmlspecialchars($cidade); ?> (<?php echo htmlspecialchars($codigo); ?>)</option>
            <?php } ?>
        </select>
    </div>
    <div class="campo_busca">
        <label for="busca_destino">Destino</label>
        <select id="busca_destino" class="campo">
            <option value="">Todas as cidades</option>
            <?php foreach ($cidades_destino as $cidade => $codigo) { ?>
                <option value="<?php echo htmlspecialchars($cidade); ?>"><?php echo htmlspecialchars($cidade); ?> (<?php echo htmlspecialchars($codigo); ?>)</option>
            <?php } ?>
        </select>
    </div>
    <div class="campo_busca">
        <label for="busca_data">Data da viagem</label>
        <input type="date" id="busca_data" class="campo">
    </div>
    <div class="botoes_busca">
        <button type="submit" class="botao_buscar">Buscar voos</button>
        <button type="reset" class="botao_limpar">Limpar</button>
    </div>
</form>

<?php if (count($destinos) > 0) { ?>
    <section class="secao_cliente">
        <div class="cabecalho_secao">
            <h2 class="titulo_secao">Para onde você quer viajar?</h2>
            <p class="subtitulo_secao">Destinos com voos programados pela Jaci Celeste.</p>
        </div>

        <div class="grade_destinos">
            <?php foreach ($destinos as $cidade => $destino) { ?>
                <a href="#viagens" class="cartao_destino" data-destino="<?php echo htmlspecialchars($cidade); ?>">
                    <span class="foto_destino">
                        <img src="../../assets/img/destinos/<?php echo $fotos_destinos[$cidade]['foto']; ?>" alt="Vista de <?php echo htmlspecialchars($cidade); ?>" loading="lazy">
                    </span>
                    <span class="info_destino">
                        <span class="estado_destino"><?php echo $fotos_destinos[$cidade]['estado']; ?></span>
                        <strong class="cidade_destino"><?php echo htmlspecialchars($cidade); ?></strong>
                        <span class="texto_destino"><?php echo $fotos_destinos[$cidade]['texto']; ?></span>
                        <span class="rodape_destino">
                            <span>
                                <?php echo $destino['quantidade']; ?> <?php if ($destino['quantidade'] == 1) { echo "voo"; } else { echo "voos"; } ?>
                                · <?php if ($destino['quantidade'] > 1) { echo "a partir de "; } ?><strong>R$ <?php echo number_format($destino['menor_preco'], 2, ",", "."); ?></strong>
                            </span>
                            <span class="seta_destino">Ver voos</span>
                        </span>
                    </span>
                </a>
            <?php } ?>
        </div>
    </section>
<?php } ?>

<section class="secao_cliente secao_viagens" id="viagens">
    <div class="cabecalho_secao cabecalho_viagens">
        <div>
            <h2 class="titulo_secao">Viagens disponíveis</h2>
            <p class="subtitulo_secao contador_voos"><?php echo count($voos); ?> voos encontrados</p>
        </div>
    </div>

    <?php if (count($voos) == 0) { ?>
        <div class="aviso_vazio">
            <strong>Nenhum voo disponível no momento.</strong>
            <span>Volte mais tarde para conferir as próximas viagens.</span>
        </div>
    <?php } ?>

    <div class="lista_voos">
        <?php foreach ($voos as $voo) { ?>

            <?php
            $partida = strtotime($voo['data_partida']);
            $chegada = strtotime($voo['data_chegada']);
            $minutos = ($chegada - $partida) / 60;
            $horas = floor($minutos / 60);
            $resto = $minutos % 60;
            ?>

            <article class="cartao_voo" data-origem="<?php echo htmlspecialchars($voo['cidade_origem']); ?>" data-destino="<?php echo htmlspecialchars($voo['cidade_destino']); ?>" data-dia="<?php echo date("Y-m-d", $partida); ?>">

                <div class="data_voo">
                    <span class="semana_voo"><?php echo $dias_semana[date("w", $partida)]; ?></span>
                    <strong><?php echo date("d", $partida); ?></strong>
                    <span><?php echo $meses[date("n", $partida)]; ?> <?php echo date("Y", $partida); ?></span>
                </div>

                <div class="trecho_voo">
                    <div class="ponta_voo">
                        <strong class="hora_voo"><?php echo date("H:i", $partida); ?></strong>
                        <span class="sigla_voo"><?php echo htmlspecialchars($voo['codigo_origem']); ?></span>
                        <span class="cidade_voo"><?php echo htmlspecialchars($voo['cidade_origem']); ?></span>
                    </div>

                    <div class="linha_voo">
                        <span class="duracao_voo"><?php echo $horas; ?>h<?php if ($resto > 0) { echo str_pad($resto, 2, "0", STR_PAD_LEFT); } ?></span>
                        <span class="traco_voo"><span class="aviao_rota">✈&#xFE0E;</span></span>
                        <span class="etiqueta"><?php echo htmlspecialchars($voo['codigo_voo']); ?></span>
                    </div>

                    <div class="ponta_voo ponta_chegada">
                        <strong class="hora_voo">
                            <?php echo date("H:i", $chegada); ?>
                            <?php if (date("Y-m-d", $chegada) != date("Y-m-d", $partida)) { ?>
                                <sup class="dia_seguinte">+1</sup>
                            <?php } ?>
                        </strong>
                        <span class="sigla_voo"><?php echo htmlspecialchars($voo['codigo_destino']); ?></span>
                        <span class="cidade_voo"><?php echo htmlspecialchars($voo['cidade_destino']); ?></span>
                    </div>
                </div>

                <div class="compra_voo">
                    <span class="preco_voo">R$ <?php echo number_format($voo['preco_voo'], 2, ",", "."); ?></span>
                    <?php if ($voo['livres'] > 0) { ?>
                        <span class="lugares_voo"><?php echo $voo['livres']; ?> lugares livres</span>
                        <a href="comprar.php?voo=<?php echo $voo['id_voo']; ?>" class="botao_comprar">Comprar</a>
                    <?php } else { ?>
                        <span class="voo_lotado">Lotado</span>
                    <?php } ?>
                </div>

            </article>
        <?php } ?>
    </div>

    <div class="aviso_vazio sem_resultado">
        <strong>Nenhum voo encontrado para essa busca.</strong>
        <span>Tente outra data ou escolha outra cidade.</span>
    </div>
</section>

<script src="../../assets/js/busca.js"></script>

<?php include("../../includes/footer.php"); ?>
