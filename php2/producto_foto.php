<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT producto_id, producto_nombre, producto_foto FROM producto WHERE producto_id = ?');
$st->execute([$id]);
$p = $st->fetch();
if (!$p) {
    flash('error', 'El producto no existe.');
    ir('producto_lista.php');
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'quitar') {
        if ($p['producto_foto'] === '') {
            $errores[] = 'Este producto no tiene imagen.';
        } else {
            $pdo->prepare("UPDATE producto SET producto_foto = '' WHERE producto_id = ?")->execute([$id]);
            borrar_foto($p['producto_foto']);
            flash('ok', 'La imagen del producto fue eliminada.');
            ir('producto_lista.php');
        }
    } else {
        $nueva = guardar_foto($_FILES['foto'] ?? [], $errFoto);
        if ($errFoto) {
            $errores[] = $errFoto;
        } elseif ($nueva === null) {
            $errores[] = 'Seleccione una imagen.';
        } else {
            try {
                $pdo->prepare('UPDATE producto SET producto_foto = ? WHERE producto_id = ?')->execute([$nueva, $id]);
                borrar_foto($p['producto_foto']);
                flash('ok', 'La imagen del producto fue actualizada.');
                ir('producto_lista.php');
            } catch (PDOException $ex) {
                borrar_foto($nueva);
                $errores[] = 'No se pudo guardar la imagen. Intente de nuevo.';
            }
        }
    }
}

$titulo = 'Imagen del producto';
$activo = 'productos';
$mod = 'productos';
$tab = 'almacen';
$tituloPestana = 'Imagen del producto';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error">
        <ul><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
<div class="panel-caja">
    <h2><?= (int) $p['producto_id'] ?> - <?= e($p['producto_nombre']) ?></h2>
    <div class="prod-img" style="width:200px;height:200px;margin-bottom:16px;">
        <?php if ($p['producto_foto'] !== ''): ?>
            <img src="<?= e($p['producto_foto']) ?>" alt="">
        <?php else: ?>
            <?= $iconos['productos'] ?>
        <?php endif; ?>
    </div>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_campo() ?>
        <input type="hidden" name="id" value="<?= (int) $p['producto_id'] ?>">
        <div class="campo">
            <label for="foto">Nueva imagen</label>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" required>
            <div class="ayuda">JPG, JPEG, PNG o WEBP. Tamaño máximo 3 MB. Resolución recomendada 300 px × 300 px o superior (cuadrada).</div>
        </div>
        <div class="acciones">
            <button type="submit" class="btn btn-celeste">Actualizar imagen</button>
            <a href="producto_lista.php" class="btn btn-gris">Cancelar</a>
        </div>
    </form>
    <?php if ($p['producto_foto'] !== ''): ?>
        <form method="post" style="margin-top:14px;" onsubmit="return confirm('¿Quitar la imagen de este producto?');">
            <?= csrf_campo() ?>
            <input type="hidden" name="id" value="<?= (int) $p['producto_id'] ?>">
            <input type="hidden" name="accion" value="quitar">
            <button type="submit" class="btn btn-rojo btn-chico">Quitar imagen</button>
        </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../php1/pie.php'; ?>
