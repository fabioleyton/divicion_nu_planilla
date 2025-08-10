<div class="col-12 form-group align-items-center sticky-top">
    <form action="/" method="POST">
        <div class="col-12 my-1 mb-2">
          <div class="<?php echo count($data)>0 ? 'd-none' : ''; ?>">
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">Máximo de columnas</div>
                </div>
                <input type="text" class="form-control" name="columnsMax" placeholder="Ingrese valor" value="<?php echo $columnsMax; ?>">
              </div><br>
              <textarea class="form-control" name="numbers" title="Total materiales" required rows="15" cols="100"><?php echo $numbers; ?></textarea> <br> 
          </div>
          <button type="submit" class="btn btn-primary" name="button">Aceptar</button>
          <a href="/" class="btn btn-danger">Limpiar</a>
        </div>
    </form>
</div>
<br>