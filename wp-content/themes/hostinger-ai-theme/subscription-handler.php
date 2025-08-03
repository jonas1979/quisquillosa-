<?php
/**
 * Manejador de suscripciones personalizado para Quisquillosa
 * Procesa el formulario de suscripción y almacena datos en MailPoet
 * 
 * ARCHIVO CREADO POR CASCADE - Sistema de suscripción completo
 * Última actualización: 2025-08-03
 */

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Procesar formulario de suscripción
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quisquillosa_subscribe'])) {
    $email = sanitize_email($_POST['email']);
    $message = '';
    $message_type = '';

    if (empty($email)) {
        $message = 'Por favor, ingresa un email válido.';
        $message_type = 'error';
    } elseif (!is_email($email)) {
        $message = 'El formato del email no es válido.';
        $message_type = 'error';
    } else {
        // Intentar usar MailPoet
        if (class_exists('\MailPoet\API\API')) {
            try {
                $mailpoet_api = \MailPoet\API\API::MP('v1');
                
                // Buscar o crear el segmento de suscriptores
                $segments = $mailpoet_api->getSegments();
                $segment_id = 1; // ID por defecto
                
                foreach ($segments as $segment) {
                    if ($segment['name'] === 'Suscriptores Quisquillosa') {
                        $segment_id = $segment['id'];
                        break;
                    }
                }
                
                // Agregar suscriptor
                $subscriber = $mailpoet_api->addSubscriber([
                    'email' => $email,
                    'status' => 'confirmed',
                ], [$segment_id]);
                
                $message = '¡Gracias por suscribirte! Te mantendremos informado sobre nuestros nuevos productos de belleza.';
                $message_type = 'success';
                
            } catch (Exception $e) {
                // Si MailPoet falla, usar tabla personalizada
                global $wpdb;
                
                // Crear tabla si no existe
                $table_name = $wpdb->prefix . 'quisquillosa_subscribers';
                $charset_collate = $wpdb->get_charset_collate();
                
                $sql = "CREATE TABLE IF NOT EXISTS $table_name (
                    id mediumint(9) NOT NULL AUTO_INCREMENT,
                    email varchar(100) NOT NULL,
                    date_subscribed datetime DEFAULT CURRENT_TIMESTAMP,
                    status varchar(20) DEFAULT 'active',
                    PRIMARY KEY (id),
                    UNIQUE KEY email (email)
                ) $charset_collate;";
                
                require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
                dbDelta($sql);
                
                // Insertar suscriptor
                $result = $wpdb->insert(
                    $table_name,
                    [
                        'email' => $email,
                        'date_subscribed' => current_time('mysql'),
                        'status' => 'active'
                    ]
                );
                
                if ($result !== false) {
                    $message = '¡Gracias por suscribirte! Te mantendremos informado sobre nuestros nuevos productos.';
                    $message_type = 'success';
                } else {
                    // Verificar si ya está suscrito
                    $existing = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM $table_name WHERE email = %s",
                        $email
                    ));
                    
                    if ($existing > 0) {
                        $message = 'Este email ya está suscrito a nuestra newsletter.';
                        $message_type = 'info';
                    } else {
                        $message = 'Ha ocurrido un error. Por favor, intenta nuevamente.';
                        $message_type = 'error';
                    }
                }
            }
        } else {
            // MailPoet no disponible, usar tabla personalizada
            global $wpdb;
            
            $table_name = $wpdb->prefix . 'quisquillosa_subscribers';
            $charset_collate = $wpdb->get_charset_collate();
            
            $sql = "CREATE TABLE IF NOT EXISTS $table_name (
                id mediumint(9) NOT NULL AUTO_INCREMENT,
                email varchar(100) NOT NULL,
                date_subscribed datetime DEFAULT CURRENT_TIMESTAMP,
                status varchar(20) DEFAULT 'active',
                PRIMARY KEY (id),
                UNIQUE KEY email (email)
            ) $charset_collate;";
            
            require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
            dbDelta($sql);
            
            $result = $wpdb->insert(
                $table_name,
                [
                    'email' => $email,
                    'date_subscribed' => current_time('mysql'),
                    'status' => 'active'
                ]
            );
            
            if ($result !== false) {
                $message = '¡Gracias por suscribirte! Te mantendremos informado sobre nuestros nuevos productos.';
                $message_type = 'success';
            } else {
                $existing = $wpdb->get_var($wpdb->prepare(
                    "SELECT COUNT(*) FROM $table_name WHERE email = %s",
                    $email
                ));
                
                if ($existing > 0) {
                    $message = 'Este email ya está suscrito a nuestra newsletter.';
                    $message_type = 'info';
                } else {
                    $message = 'Ha ocurrido un error. Por favor, intenta nuevamente.';
                    $message_type = 'error';
                }
            }
        }
    }
    
    // Mostrar mensaje en la página
    if (!empty($message)) {
        add_action('wp_head', function() use ($message, $message_type) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    var messageDiv = document.createElement('div');
                    messageDiv.className = 'subscription-message subscription-{$message_type}';
                    messageDiv.innerHTML = '{$message}';
                    messageDiv.style.cssText = 'padding: 15px; margin: 20px 0; border-radius: 5px; font-weight: bold;';
                    
                    if ('{$message_type}' === 'success') {
                        messageDiv.style.backgroundColor = '#d4edda';
                        messageDiv.style.color = '#155724';
                        messageDiv.style.border = '1px solid #c3e6cb';
                    } else if ('{$message_type}' === 'error') {
                        messageDiv.style.backgroundColor = '#f8d7da';
                        messageDiv.style.color = '#721c24';
                        messageDiv.style.border = '1px solid #f5c6cb';
                    } else {
                        messageDiv.style.backgroundColor = '#d1ecf1';
                        messageDiv.style.color = '#0c5460';
                        messageDiv.style.border = '1px solid #bee5eb';
                    }
                    
                    var form = document.querySelector('form');
                    if (form) {
                        form.parentNode.insertBefore(messageDiv, form);
                    }
                });
            </script>";
        });
    }
}
