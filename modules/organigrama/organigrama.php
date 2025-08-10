<?php
require_once 'config.php';
require_once 'auth/session.php';
?>
<style>
:root {
  --primary: #FE4D01;
  --card-bg: #fff;
  --card-border: #ddd;
  --card-shadow: rgba(0, 0, 0, 0.1);
}

/* ===== ESTILOS EXCLUSIVOS PARA ORGANIGRAMA ===== */
.org-container {
  position: relative;
  width: 100%;
  padding: 60px 0;
  display: flex;
  justify-content: center;
}

.org-wrapper {
  position: relative;
  width: 900px;
  min-height: 520px;
  margin: 0 auto;
}

.org-svg-connections {
  position: absolute;
  top: 0; 
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 0;
}

.org-node {
  position: absolute;
  width: 200px;
  background-color: var(--card-bg);
  border: 1px solid var(--card-border);
  border-radius: 6px;
  box-shadow: 0 2px 6px var(--card-shadow);
  font-family: sans-serif;
  text-align: center;
  z-index: 1;
}

.org-node .card-header {
  background-color: var(--primary);
  color: white;
  font-weight: bold;
  padding: 8px;
  border-top-left-radius: 6px;
  border-top-right-radius: 6px;
}

.org-node .card-body {
  padding: 10px;
  font-size: 14px;
  color: #333;
}

/* Posiciones específicas para organigrama */
#node-gerente { top: 20px;  left: 350px; }
#node-ux      { top: 180px; left: 100px; }
#node-dba     { top: 180px; left: 350px; }
#node-infra   { top: 180px; left: 600px; }
#node-ud      { top: 340px; left: 100px; }
#node-twl     { top: 340px; left: 600px; }

/* ===== ESTILOS EXCLUSIVOS PARA INFRAESTRUCTURA ===== */
.infra-page {
  display: flex;
}

body {
  font-family: 'Inter', sans-serif;
  background-color: #f0f4f8;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: 100vh;
  padding: 20px;
  overflow-x: auto;
}

.infra-container {
  position: relative;
  width: 1200px;
  margin: auto;
}

.infra-title {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1a202c;
  margin-bottom: 30px;
  text-align: center;
}

.infra-component-group {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 20px 0;
  position: relative;
}

.infra-component {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 15px;
  text-align: center;
  position: relative;
}

.infra-component img {
  width: 200px;
  height: 200px;
  object-fit: contain;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  padding: 5px;
  background-color: #ffffff;
}

.infra-component .label {
  margin-top: 8px;
  font-size: 0.9rem;
  font-weight: 600;
  color: #2d3748;
}

.infra-vm-group {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  margin-top: 10px;
  padding: 10px;
  border: 1px dashed #cbd5e0;
  border-radius: 8px;
  background-color: #f7fafc;
}

.infra-vm-group .infra-component {
  margin: 5px 10px;
}

.infra-vm-group .infra-component img {
  width: 90px;
  height: 90px;
}

.infra-svg-connections {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 5;
}

.infra-svg-connections line {
  stroke: #4299e1;
  stroke-width: 2;
  marker-end: url(#infra-arrowhead);
}

.infra-svg-connections marker {
  fill: #4299e1;
}

/* Estilos para el área de sistemas */
.infra-systems-area {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 20px;
  border: 2px solid #3182ce;
  border-radius: 16px;
  background-color: #ebf8ff;
  box-shadow: 0 5px 15px rgba(49, 130, 206, 0.2);
  width: 350px;
  margin-bottom: 20px;
}

.infra-systems-area-title {
  font-size: 1.2rem;
  font-weight: 700;
  color: #2b6cb0;
  margin-bottom: 15px;
  text-align: center;
}

.infra-systems-icons {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 15px;
}

.infra-systems-icons .infra-component img {
  width: 105px;
  height: 105px;
}

.infra-systems-icons .infra-component .label {
  font-size: 0.7rem;
}

/* Estilos para la sección "Toda la empresa" */
.infra-company-wide-area {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 40px;
  padding: 30px;
  border: 2px solid #38a169;
  border-radius: 16px;
  background-color: #e6fffa;
  box-shadow: 0 5px 15px rgba(56, 161, 105, 0.2);
}

.infra-company-wide-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2f855a;
  margin-bottom: 20px;
  text-align: center;
}

.infra-company-wide-icons {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
  max-width: 1000px;
}

.infra-company-wide-icons .infra-component img {
  width: 105px;
  height: 105px;
}

.infra-company-wide-icons .infra-component .label {
  font-size: 0.8rem;
}

/* Contenedor principal para organizar el layout */
.infra-main-layout-wrapper {
  display: flex;
  justify-content: space-between;
  width: 100%;
  align-items: flex-start;
  gap: 30px;
}

.infra-main-diagram-flow {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex-grow: 1;
  width: 100%;
}

#infra-diagram-container {
  position: relative;
  overflow: hidden;
  width: 100%;
}

#infra-connections-svg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 1;
}

/* NUEVA ESTRUCTURA PARA EL FLUJO PRINCIPAL */
.infra-diagram-column {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
}

.infra-diagram-row {
  display: flex;
  justify-content: center;
  width: 100%;
  margin: 20px 0;
}

/* Para los servidores en la misma fila */
.servers-row {
  display: flex;
  justify-content: space-around;
  width: 100%;
  margin: 20px 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .infra-title {
    font-size: 1.8rem;
  }
  
  .infra-component img {
    width: 150px;
    height: 150px;
  }
  
  .infra-vm-group .infra-component img {
    width: 70px;
    height: 70px;
  }
  
  .infra-component .label {
    font-size: 0.8rem;
  }
  
  .infra-systems-area {
    width: 100%;
    margin-bottom: 20px;
  }
  
  .infra-systems-area-title, 
  .infra-company-wide-title {
    font-size: 1.2rem;
  }
  
  .infra-systems-icons .infra-component img, 
  .infra-company-wide-icons .infra-component img {
    width: 80px;
    height: 80px;
  }
  
  .infra-main-layout-wrapper {
    flex-direction: column;
    align-items: center;
    gap: 20px;
  }
  
  .servers-row {
    flex-direction: column;
    align-items: center;
  }
}

/* Marcador para organigrama */
.organigrama-container .svg-connections line {
  stroke: #4a5568;
  stroke-width: 2;
  marker-end: url(#arrow-org);
}
</style>

<!-- SVG marker flecha para organigrama -->
<svg style="display: none;">
  <defs>
    <marker id="arrow-org" markerWidth="6" markerHeight="6" refX="6" refY="3" orient="auto">
      <path d="M0,0 L6,3 L0,6" fill="#4a5568"/>
    </marker>
  </defs>
</svg>

<!-- Primer diagrama - Organigrama -->
<div class="org-container">
  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-boxes me-2"></i>
      <h5 class="mb-0">Organigrama Dpto. Sistemas e Infraestructura</h5>
    </div>
    <div class="card-body">
      <div class="organigrama-container">
        <div class="org-wrapper">
          <svg class="org-svg-connections"></svg>

          <div id="node-gerente" class="org-node">
            <div class="card-header">Lucas Aspis</div>
            <div class="card-body">Gerente de Sistemas</div>
          </div>
          <div id="node-ux" class="org-node">
            <div class="card-header">Gonzalo Liria</div>
            <div class="card-body">Director de desarrollo y diseño UI/UX</div>
          </div>
          <div id="node-dba" class="org-node">
            <div class="card-header">Ignacio Casais</div>
            <div class="card-body">Director DBA</div>
          </div>
          <div id="node-infra" class="org-node">
            <div class="card-header">Lucas Aspis</div>
            <div class="card-body">Director Infraestructura</div>
          </div>
          <div id="node-ud" class="org-node">
            <div class="card-header">Sin Definir</div>
            <div class="card-body">Desarrollador y Op. DB</div>
          </div>
          <div id="node-twl" class="org-node">
            <div class="card-header">Sin Definir</div>
            <div class="card-body">Técnico Windows/Linux</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Segundo diagrama - Infraestructura -->
<div id="infra-diagram-container">
  <div class="card card-module mb-4">
    <div class="card-header card-module-header d-flex align-items-center">
      <i class="bi bi-boxes me-2"></i>
      <h5 class="mb-0">Diagrama de Infraestructura IT Empresarial</h5>
    </div>
    <div class="card-body">
      <svg id="infra-connections-svg">
        <defs>
          <marker id="infra-arrowhead" markerWidth="10" markerHeight="7"
                  refX="0" refY="3.5" orient="auto">
            <polygon points="0 0, 10 3.5, 0 7" fill="#4299e1"/>
          </marker>
        </defs>
      </svg>

      <div class="infra-main-layout-wrapper">
        <!-- Área de Sistemas -->
		
        <div id="systems-area" class="infra-systems-area">
          <h2 class="infra-systems-area-title">Área de Sistemas</h2>
          <div class="infra-systems-icons">
            <div class="infra-component">
              <img src="images/workstation.jpg" alt="Icono de Workstation">
              <div class="label">Workstation</div>
            </div>
            <div class="infra-component">
              <img src="images/workstation.jpg" alt="Icono de Workstation">
              <div class="label">Workstation</div>
            </div>
            <div class="infra-component">
              <img src="images/workstation.jpg" alt="Icono de Workstation">
              <div class="label">Workstation</div>
            </div>
            <div class="infra-component">
              <img src="images/workstation.jpg" alt="Icono de Workstation">
              <div class="label">Workstation</div>
            </div>
            <div class="infra-component">
              <img src="images/workstation.jpg" alt="Icono de Workstation">
              <div class="label">Workstation</div>
            </div>
          </div>
        </div>

        <div class="infra-main-diagram-flow">
          <div class="infra-diagram-column">
            
            <!-- Nivel de Conexiones a Internet - Misma fila -->
            <div class="infra-diagram-row">
              <div id="isp1" class="infra-component">
                <img src="images/isp.png" alt="Icono de ISP1" class="rounded-full">
                <div class="label">ISP1</div>
              </div>
              
              <div style="width: 100px;"></div> <!-- Espacio entre ISPs -->
              
              <div id="isp2" class="infra-component">
                <img src="images/isp.png" alt="Icono de ISP2" class="rounded-full">
                <div class="label">ISP2</div>
              </div>
            </div>

            <!-- Nivel de Seguridad y Balanceo - Centro -->
            <div class="infra-diagram-row">
              <div id="firewall" class="infra-component">
                <img src="images/firewall.png" alt="Icono de Firewall" class="w-20 h-20 object-contain">
                <div class="label">Firewall / Router / Load Balancer</div>
              </div>
            </div>

            <!-- Nivel de Switch Principal - Centro -->
            <div class="infra-diagram-row">
              <div id="main-switch" class="infra-component">
                <img src="images/switch.png" alt="Icono de Switch Principal" class="w-20 h-20 object-contain">
                <div class="label">Switch Principal</div>
              </div>
            </div>

            <!-- Nivel de Servidores y VMs - Misma fila -->
            <div class="servers-row">
              <!-- SERVER ardc1plp001 y sus VMs (izquierda) -->
              <div class="infra-component-group">
                <div id="server-prod" class="infra-component">
				  <img src="images/servers.png" alt="Icono de Servidor de Producción">
                  <div class="label">SERVER FISICO ARDC1PLP001</div>

				</div>
                <div class="infra-vm-group">
                  <div id="vm-prod-sys" class="infra-component">
                    <img src="images/vps.png" alt="Icono de VM Sistema Producción">
                    <div class="label">Sistema Producción</div>
                  </div>
                  <div id="vm-prod-db" class="infra-component">
                    <img src="images/virtual-db.png" alt="Icono de VM DB Producción">
                    <div class="label">DB Producción</div>
                  </div>
                  <div id="vm-ad" class="infra-component">
                    <img src="images/ad.png" alt="Icono de VM Controlador de Dominio AD">
                    <div class="label">Controlador de Dominio AD</div>
                  </div>
                  <div id="vm-prod-other" class="infra-component">
                    <img src="images/vps.png" alt="Icono de Otras VMs Producción">
                    <div class="label">Más VMs</div>
                  </div>
                </div>
              </div>

              <!-- Espacio entre servidores -->
              <div style="width: 100px;"></div>

              <!-- SERVER ardc1pld001 y sus VMs (derecha) -->
              <div class="infra-component-group">
                <div id="server-dev" class="infra-component">
                  <img src="images/servers.png" alt="Icono de Servidor de Desarrollo">
                  <div class="label">SERVER FISICO ARDC1PLD001</div>
                </div>
                <div class="infra-vm-group">
                  <div id="vm-dev-sys" class="infra-component">
                    <img src="images/vps.png" alt="Icono de VM Sistema Desarrollo">
                    <div class="label">Sistema Desarrollo</div>
                  </div>
                  <div id="vm-homologation-sys" class="infra-component">
                    <img src="images/vps.png" alt="Icono de VM Sistema Homologación">
                    <div class="label">Sistema Homologación</div>
                  </div>
                  <div id="vm-dev-db" class="infra-component">
                    <img src="images/virtual-db.png" alt="Icono de VM DB Desarrollo">
                    <div class="label">DB Desarrollo</div>
                  </div>
                  <div id="vm-homologation-db" class="infra-component">
                    <img src="images/virtual-db.png" alt="Icono de VM DB Homologación">
                    <div class="label">DB Homologación</div>
                  </div>
                  <div id="vm-dev-other" class="infra-component">
                    <img src="images/vps.png" alt="Icono de Otras VMs Desarrollo">
                    <div class="label">Otras VMs</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Switch de Distribución - Centro -->
            <div class="infra-diagram-row">
              <div id="distribution-switch" class="infra-component">
                <img src="images/switch.png" alt="Icono de Switch de Distribución">
                <div class="label">Switch de Distribución</div>
              </div>
            </div>

            <!-- Área de Toda la Empresa -->
            <div class="infra-diagram-row">
              <div id="company-wide-area" class="infra-company-wide-area w-full">
                <h2 class="infra-company-wide-title">Toda la Empresa y sus Sectores</h2>
                <div class="infra-company-wide-icons">
                  <!-- 15 Workstations en 3 filas de 5 -->
                  <?php for ($i = 0; $i < 15; $i++): ?>
                    <div class="infra-component">
                      <img src="images/workstation.jpg" alt="Icono de Workstation">
                      <div class="label">Workstation</div>
                    </div>
                  <?php endfor; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// ===== JAVASCRIPT EXCLUSIVO PARA ORGANIGRAMA =====
(function() {
  const svg = document.querySelector(".org-svg-connections");
  const container = document.querySelector(".org-wrapper");

  function drawOrgArrow(fromId, toId, color = "#4a5568") {
    const fromEl = document.getElementById(fromId);
    const toEl = document.getElementById(toId);
    if (!fromEl || !toEl) return;

    const fromRect = fromEl.getBoundingClientRect();
    const toRect = toEl.getBoundingClientRect();
    const contRect = container.getBoundingClientRect();

    const start = {
      x: fromRect.left - contRect.left + fromRect.width / 2,
      y: fromRect.bottom - contRect.top
    };
    
    const end = {
      x: toRect.left - contRect.left + toRect.width / 2,
      y: toRect.top - contRect.top
    };

    const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
    line.setAttribute("x1", start.x);
    line.setAttribute("y1", start.y);
    line.setAttribute("x2", end.x);
    line.setAttribute("y2", end.y);
    line.setAttribute("stroke", color);
    line.setAttribute("stroke-width", "2");
    line.setAttribute("marker-end", "url(#arrow-org)");
    svg.appendChild(line);
  }

  function renderOrgLines() {
    svg.innerHTML = "";
    const connections = [
      ["node-gerente", "node-ux"],
      ["node-gerente", "node-dba"],
      ["node-gerente", "node-infra"],
      ["node-ux", "node-ud"],
      ["node-infra", "node-twl"]
    ];
    
    connections.forEach(([from, to]) => drawOrgArrow(from, to));
  }

  window.addEventListener("load", renderOrgLines);
  window.addEventListener("resize", renderOrgLines);
})();

// ===== JAVASCRIPT EXCLUSIVO PARA INFRAESTRUCTURA =====
document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('infra-diagram-container');
  const svg = document.getElementById('infra-connections-svg');

  function drawInfraConnection(fromId, toId) {
    const fromEl = document.getElementById(fromId);
    const toEl = document.getElementById(toId);
    if (!fromEl || !toEl) return;

    const fromRect = fromEl.getBoundingClientRect();
    const toRect = toEl.getBoundingClientRect();
    const contRect = container.getBoundingClientRect();

    const start = {
      x: fromRect.left - contRect.left + fromRect.width / 2,
      y: fromRect.top - contRect.top + fromRect.height / 2
    };
    
    const end = {
      x: toRect.left - contRect.left + toRect.width / 2,
      y: toRect.top - contRect.top + toRect.height / 2
    };

    const line = document.createElementNS('http://www.w3.org/2000/svg','line');
    line.setAttribute('x1', start.x);
    line.setAttribute('y1', start.y);
    line.setAttribute('x2', end.x);
    line.setAttribute('y2', end.y);
    line.setAttribute('stroke', '#4299e1');
    line.setAttribute('stroke-width', '2');
    line.setAttribute('marker-end', 'url(#infra-arrowhead)');
    svg.appendChild(line);
  }

  function renderInfraConnections() {
    const defs = svg.querySelector('defs');
    svg.innerHTML = '';
    if (defs) svg.appendChild(defs);
    
    // Conexiones corregidas según el diagrama
    const connections = [
      // Conexiones desde los ISPs al firewall
      ['isp1','firewall'],
      ['isp2','firewall'],
      
      // Conexión del firewall al switch principal
      ['firewall','main-switch'],
      
      // Conexiones del switch principal a los servidores y área de sistemas
      ['main-switch','server-prod'],
      ['main-switch','server-dev'],
      ['main-switch','systems-area'],
      
      // Conexión del servidor de producción al switch de distribución
      ['server-prod','distribution-switch'],
      
      // Conexión del switch de distribución al área de toda la empresa
      ['distribution-switch','company-wide-area']
    ];
    
    connections.forEach(([from, to]) => drawInfraConnection(from, to));
  }

  const resizeObserver = new ResizeObserver(() => {
    renderInfraConnections();
  });
  
  if (container) {
    resizeObserver.observe(container);
    renderInfraConnections();
  }
});
</script>