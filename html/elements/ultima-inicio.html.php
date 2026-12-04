<!-- HTML con tu variable de sesión PHP -->
<div class="badge-hora">
  <span class="icono">🕒</span>
  <div class="info">
    <span class="etiqueta">Hora registrada</span>
    <span class="valor"><?php echo htmlspecialchars($_SESSION['tu_hora'] ?? 'Sin registro'); ?></span>
  </div>
</div>

<!-- Estilos CSS -->
<style>
  .badge-hora {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    color: #f8fafc;
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.2);
    font-family: system-ui, -apple-system, sans-serif;
  }

  .badge-hora .icono {
    font-size: 1.5rem;
    background: rgba(255, 255, 255, 0.08);
    padding: 8px;
    border-radius: 10px;
    line-height: 1;
  }

  .badge-hora .info {
    display: flex;
    flex-direction: column;
  }

  .badge-hora .etiqueta {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 600;
  }

  .badge-hora .valor {
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    font-variant-numeric: tabular-nums;
    margin-top: 2px;
  }
</style>
