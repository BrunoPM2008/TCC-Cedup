<?php
$sql_log = "SELECT * FROM logs ORDER BY data_hora DESC;";
$res_log = mysqli_query($id, "$sql_log");
?>

<div class="Logs">
    <div class="log">
        <h2>Logs de ADM</h2>
        <?php if (mysqli_num_rows($res_log) > 0) { ?>
            <?php while ($linhaLog = mysqli_fetch_assoc($res_log)) { ?>
                <div class="solicitacao">
                    <div class="text">
                        <div class="acao">
                            <span class="limite-texto"><?php echo "Ação: " . $linhaLog['acao']; ?></span>
                        </div>
                        <div class="desc">
                            <span><?php echo "Detalhe: " . $linhaLog['detalhes']; ?></span>
                            
                        <p style="color: #ccc; font-size: 1em; text-align: left;">
                            <?php echo "Data: " . $linhaLog['data_hora']; ?>
                        </p>

                        </div>
                    </div>
                    <div class="delet">
                        <a href="Php/delete_log.php?id_log=<?php echo $linhaLog['id_log']; ?>'"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
            <?php } ?>

        <?php } else { ?>
            <p style="color: gray;">Nenhum log encontrado até o momento.</p>
        <?php } ?>
    </div>
</div>