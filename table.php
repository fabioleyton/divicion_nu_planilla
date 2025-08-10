<div class="col-sm-7 col-md-12 col-lg-6 col-xl-6">
    <table class="table table-sm table-dark">
        <thead class="thead-dark">
            <tr>
                <th class="text-center" scope="col">Total Semana</th>
                <th class="text-center" scope="col">Columna 1</th>
                <th class="text-center" scope="col">Columna 2</th>
                <?php if (isset($values["Days"][3])) { ?>
                    <th class="text-center" scope="col">Columna 3</th>
                <?php } ?>
                <th class="text-center" scope="col">total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($values["Materials"] as $key => $value) { ?>
                <tr>
                    <td class="text-center" scope="row"><?php echo $value[0]; ?></td>
                    <td class="text-center" ><?php echo isset($value[1]) ? $value[1] : ""; ?></td>
                    <td class="text-center" ><?php echo isset($value[2]) ? $value[2] : ""; ?></td>
                    <?php if (isset($value[3])) { ?>
                        <td class="text-center"><?php echo $value[3]; ?></td>
                    <?php } else { ?>
                        <td class="text-center"></td>
                    <?php } ?>
                </tr>
            <?php } ?>
            <tr>
                <td class="text-center" >Totales =></td>
                <td class="text-center" ><?php echo $values["Days"][1]; ?></td>
                <td class="text-center" ><?php echo $values["Days"][2]; ?></td>
                <?php if (isset($values["Days"][3])) { ?>
                    <td class="text-center" ><?php echo $values["Days"][3]; ?></td>
                <?php } ?>
                <td class="text-center" ><?php echo $values["Total"]; ?></td>
            </tr>
        </tbody>
    </table>
</div>
