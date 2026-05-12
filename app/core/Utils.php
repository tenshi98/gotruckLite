<?php
/**
 * Funciones globales
 */
class Utils{
    /**
     * Genera el HTML de la barra lateral basado en un array de configuración.
     *
     * @param array $menuItems Estructura del menú.
     * @param string $currentPath El path actual para marcar el item 'active'.
     * @return string HTML generado.
     */
    public function renderSidebar(array $menuItems, string $basePath, string $currentPath = ''): string {
        $html = '<ul class="sidebar-nav">';

        foreach ($menuItems as $item) {
            // Manejamos el encabezado de sección
            if (isset($item['header'])) {
                $html .= sprintf('<li class="sidebar-header">%s</li>', htmlspecialchars($item['header']));
                continue;
            }

            // Lógica para clase activa
            $isActive = ($currentPath === $item['href']) ? ' active' : '';

            // Construcción del item de lista
            $html .= sprintf(
                '<li class="sidebar-item%s">
                    <a class="sidebar-link" href="%s">
                        <i class="align-middle" data-feather="%s"></i>
                        <span class="align-middle">%s</span>
                    </a>
                </li>',
                $isActive,
                htmlspecialchars($basePath.'/'.$item['href']),
                htmlspecialchars($item['icon']),
                htmlspecialchars($item['label'])
            );
        }

        $html .= '</ul>';
        return $html;
    }


}
