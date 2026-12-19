<?php

namespace App\DataFixtures;

use App\Entity\Beneficio;
use App\Entity\Venta;
use App\Entity\DetalleVenta;
use App\Entity\Historial;
use App\Entity\Producto;
use App\Entity\Usuario;
use App\Enum\UserRole;
use App\Enum\Status;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
    private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {

        $nombres = [
            'Martina', 'Adolfo', 'Agustin', 'Felipe', 'Alberto',
            'Andrés', 'Ariel', 'Benjamin', 'Matias', 'Diego',
            'Carlos', 'Pablo', 'Cristian', 'Luis', 'David',
            'Belén', 'Eduardo', 'Antonela', 'Fernando',
            'Francisco', 'Gonzalo', 'Constanza', 'Guillermo',
            'Sofia', 'Pia', 'Ignacio', 'Evangelina', 'Julieta',
            'Laura', 'Iván', 'Julian', 'Emilia', 'Jorge',
            'Jose', 'Juan', 'Gaspar', 'Marta', 'Miguel',
            'Rodrigo', 'Mateo', 'Oscar', 'Pedro', 'Josefina',
            'Rafael', 'Renata', 'Rubén', 'Salvador',
            'Santiago', 'Sergio', 'Susana', 'Verónica',
            'Vicente', 'Víctor', 'Victoria', 'Paula',
            'Alejandro', 'Javier', 'Tomás', 'Romina',
            'Lorena', 'Gabriel', 'Juan Pablo', 'Omar', 'Julia'
        ];

        $apellidos = [
            'González', 'Rodríguez', 'Gómez', 'Fernández',
            'Martínez', 'Pérez', 'García', 'Sánchez',
            'Romero', 'Sosa', 'Álvarez', 'Torres',
            'Ruiz', 'Ramírez', 'Flores', 'Acosta',
            'Benítez', 'Medina', 'Suárez', 'Herrera',
            'Aguirre', 'Gutiérrez', 'Giménez', 'Molina',
            'Silva', 'Castro', 'Rojas', 'Ortíz',
            'Núñez', 'Luna', 'Juárez', 'Cabrera',
            'Ríos', 'Ferreyra', 'Godoy', 'Morales',
            'Domínguez', 'Moreno', 'Peralta', 'Vega',
            'Carrizo', 'Quiroga', 'Castillo', 'Ledesma',
            'Muñoz', 'Ojeda', 'Ponce', 'Vera',
            'Vázquez', 'Villalba', 'Cardozo', 'Navarro',
            'Ramos', 'Arias', 'Coronel', 'Córdoba',
            'Figueroa', 'Correa', 'Cáceres', 'Vargas',
            'Maldonado', 'Mansilla', 'Farías', 'Rivero',
            'Paz', 'Miranda', 'Roldán', 'Méndez',
            'Lucero', 'Cruz', 'Hernández', 'Agüero',
            'Páez', 'Blanco', 'Mendoza', 'Barrios',
            'Escobar', 'Ávila', 'Soria', 'Leiva',
            'Acuña', 'Martin', 'Maidana', 'Moyano',
            'Campos', 'Olivera', 'Duarte', 'Soto',
            'Franco', 'Bravo', 'Valdéz', 'Toledo',
            'Montenegro', 'Leguizamón', 'Chávez',
            'Arce', 'López', 'Díaz'
        ];

        $calles = [
            '9 de Julio', '4 de Enero', 'San Jerónimo',
            '1 de Mayo', 'Córdoba', 'Corrientes',
            'Moreno', 'San Martin', 'Entre Rios',
            'San Lorenzo', 'Urquiza', 'La Rioja',
            'Salta', 'Mendoza', 'Cruz Roja',
            'Suipacha', 'Mariano Comas', 'Iturraspe',
            'Maipú', 'Zenteno', 'Junin',
            'Santiago del Estero', 'Rivadavia',
            'Las Heras', 'Francia', 'Alvear',
            'Mitre', 'Lavalle', 'Primera Junta',
            'Juan de Garay', 'Candioti', 'Necochea',
            'Gral. Paz', 'Pedro Ferre',
            'Saavedra', 'Catamarca', 'Tucumán'
        ];

        $emails = [
            'gmail.com',
            'hotmail.com',
            'yahoo.com',
            'outlook.com'
        ];

        $roles = UserRole::cases();

        $cantidadUsuarios = 40;

        for ($i = 1; $i <= $cantidadUsuarios; $i++) {
            $nombre = $nombres[array_rand($nombres)];
            $apellido = $apellidos[array_rand($apellidos)];
            $dominio = $emails[array_rand($emails)];

            $slugNombre = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', str_replace(' ', '', $nombre)));
            $slugApellido = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', str_replace(' ', '', $apellido)));
            $email = sprintf('%s.%s%d@%s', $slugNombre, $slugApellido, $i, $dominio);

            $usuario = new Usuario();
            $usuario->setNombre($nombre);
            $usuario->setApellido($apellido);
            $usuario->setDni((string) rand(20000000, 48999999));
            $usuario->setTelefono('0342-' . rand(4000000, 4999999));
            $usuario->setEmail($email);
            $usuario->setDireccion($calles[array_rand($calles)] . ' ' . rand(100, 4000));

            $rolAleatorio = $roles[array_rand($roles)];
            $usuario->setRoles($rolAleatorio);

            $Foto = match ($rolAleatorio) {
            UserRole::ROLE_SUPER_ADMIN => 'images/default/superadmin/avatar-super-admin.png',
            UserRole::ROLE_ADMINISTRADOR => 'images/default/admin/avatar-admin.png',
            UserRole::ROLE_VENDEDOR => 'images/default/vendedor/avatar-vendedor.png',
            UserRole::ROLE_PENDIENTE => 'images/default/pendiente/avatar-pendiente.png',
            };

            $usuario->setFoto($Foto);

            $passwordPlano = 'usuario' . $i;
            $passwordHash = $this->passwordHasher->hashPassword(
                $usuario,
                $passwordPlano
            );
            $usuario->setPassword($passwordHash);

            $manager->persist($usuario);

            $manager->flush();
            
            $this->addReference('usuario_' . $i, $usuario);
        }
            //superadmin
            $super_admin = new Usuario();
            $super_admin->setNombre('super');
            $super_admin->setApellido('admin');
            $super_admin->setDni((string) rand(20000000, 48999999));
            $super_admin->setTelefono('0342-' . rand(4000000, 4999999));
            $super_admin->setEmail('superadmin@gmail.com');
            $super_admin->setDireccion($calles[array_rand($calles)] . ' ' . rand(100, 4000));

            $rolAleatorio = UserRole::from('ROLE_SUPER_ADMIN');
            $super_admin->setRoles($rolAleatorio);

            $Foto = 'images/default/superadmin/avatar-super-admin.png';

            $super_admin->setFoto($Foto);

            $passwordPlano = '12345678';
            $passwordHash = $this->passwordHasher->hashPassword(
                $super_admin,
                $passwordPlano
            );
            $super_admin->setPassword($passwordHash);

            $manager->persist($super_admin);

            $manager->flush();

            //admin
            $admin = new Usuario();
            $admin->setNombre('admin');
            $admin->setApellido('sistema');
            $admin->setDni((string) rand(20000000, 48999999));
            $admin->setTelefono('0342-' . rand(4000000, 4999999));
            $admin->setEmail('admin@gmail.com');
            $admin->setDireccion($calles[array_rand($calles)] . ' ' . rand(100, 4000));

            $rolAleatorio = UserRole::from('ROLE_ADMINISTRADOR');
            $admin->setRoles($rolAleatorio);

            $Foto = 'images/default/admin/avatar-admin.png';

            $admin->setFoto($Foto);

            $passwordPlano = '12345678';
            $passwordHash = $this->passwordHasher->hashPassword(
                $admin,
                $passwordPlano
            );
            $admin->setPassword($passwordHash);

            $manager->persist($admin);

            $manager->flush();

            //pendiente
            $pendiente = new Usuario();
            $pendiente->setNombre('pendiente');
            $pendiente->setApellido('sistema');
            $pendiente->setDni((string) rand(20000000, 48999999));
            $pendiente->setTelefono('0342-' . rand(4000000, 4999999));
            $pendiente->setEmail('pendiente@gmail.com');
            $pendiente->setDireccion($calles[array_rand($calles)] . ' ' . rand(100, 4000));

            $rolAleatorio = UserRole::from('ROLE_PENDIENTE');
            $pendiente->setRoles($rolAleatorio);

            $Foto = 'images/default/pendiente/avatar-pendiente.png';

            $pendiente->setFoto($Foto);

            $passwordPlano = '12345678';
            $passwordHash = $this->passwordHasher->hashPassword(
                $pendiente,
                $passwordPlano
            );
            $pendiente->setPassword($passwordHash);

            $manager->persist($pendiente);

            $manager->flush();

            //vendedor
            $vendedor = new Usuario();
            $vendedor->setNombre('vendedor');
            $vendedor->setApellido('sistema');
            $vendedor->setDni((string) rand(20000000, 48999999));
            $vendedor->setTelefono('0342-' . rand(4000000, 4999999));
            $vendedor->setEmail('vendedor@gmail.com');
            $vendedor->setDireccion($calles[array_rand($calles)] . ' ' . rand(100, 4000));

            $rolAleatorio = UserRole::from('ROLE_VENDEDOR');
            $vendedor->setRoles($rolAleatorio);

            $Foto = 'images/default/vendedor/avatar-vendedor.png';

            $vendedor->setFoto($Foto);

            $passwordPlano = '12345678';
            $passwordHash = $this->passwordHasher->hashPassword(
                $vendedor,
                $passwordPlano
            );
            $vendedor->setPassword($passwordHash);

            $manager->persist($vendedor);

            $manager->flush();

       //beneficios 

        $nombres = [
            'Martina', 'Adolfo', 'Agustin', 'Felipe', 'Alberto',
            'Andrés', 'Ariel', 'Benjamin', 'Matias', 'Diego',
            'Carlos', 'Pablo', 'Cristian', 'Luis', 'David',
            'Belén', 'Eduardo', 'Antonela', 'Fernando',
            'Francisco', 'Gonzalo', 'Constanza', 'Guillermo',
            'Sofia', 'Pia', 'Ignacio', 'Evangelina', 'Julieta',
            'Laura', 'Iván', 'Julian', 'Emilia', 'Jorge',
            'Jose', 'Juan', 'Gaspar', 'Marta', 'Miguel',
            'Rodrigo', 'Mateo', 'Oscar', 'Pedro', 'Josefina',
            'Rafael', 'Renata', 'Rubén', 'Salvador',
            'Santiago', 'Sergio', 'Susana', 'Verónica',
            'Vicente', 'Víctor', 'Victoria', 'Paula',
            'Alejandro', 'Javier', 'Tomás', 'Romina',
            'Lorena', 'Gabriel', 'Juan Pablo', 'Omar', 'Julia'
        ];

        $apellidos = [
            'González', 'Rodríguez', 'Gómez', 'Fernández',
            'Martínez', 'Pérez', 'García', 'Sánchez',
            'Romero', 'Sosa', 'Álvarez', 'Torres',
            'Ruiz', 'Ramírez', 'Flores', 'Acosta',
            'Benítez', 'Medina', 'Suárez', 'Herrera',
            'Aguirre', 'Gutiérrez', 'Giménez', 'Molina',
            'Silva', 'Castro', 'Rojas', 'Ortíz',
            'Núñez', 'Luna', 'Juárez', 'Cabrera',
            'Ríos', 'Ferreyra', 'Godoy', 'Morales',
            'Domínguez', 'Moreno', 'Peralta', 'Vega',
            'Carrizo', 'Quiroga', 'Castillo', 'Ledesma',
            'Muñoz', 'Ojeda', 'Ponce', 'Vera',
            'Vázquez', 'Villalba', 'Cardozo', 'Navarro',
            'Ramos', 'Arias', 'Coronel', 'Córdoba',
            'Figueroa', 'Correa', 'Cáceres', 'Vargas',
            'Maldonado', 'Mansilla', 'Farías', 'Rivero',
            'Paz', 'Miranda', 'Roldán', 'Méndez',
            'Lucero', 'Cruz', 'Hernández', 'Agüero',
            'Páez', 'Blanco', 'Mendoza', 'Barrios',
            'Escobar', 'Ávila', 'Soria', 'Leiva',
            'Acuña', 'Martin', 'Maidana', 'Moyano',
            'Campos', 'Olivera', 'Duarte', 'Soto',
            'Franco', 'Bravo', 'Valdéz', 'Toledo',
            'Montenegro', 'Leguizamón', 'Chávez',
            'Arce', 'López', 'Díaz'
        ];

        $titulosBeneficios = [
            '20% OFF en cafetería y pastelería',
            'Pase libre y 2x1 en matrícula de gimnasio',
            '15% de descuento en librería e insumos',
            'Menú ejecutivo con bebida incluida',
            'Hasta 6 cuotas sin interés en accesorios',
            '10% OFF en perfumería y cuidado personal',
            '2x1 en entradas de cine de lunes a miércoles',
            '15% OFF en indumentaria deportiva',
        ];

        $descripciones = [
            'Descuento válido de lunes a viernes presentando credencial o DNI.',
            'Promoción disponible en comercios adheridos sujeta a stock.',
            'No acumulable con otras ofertas ni descuentos vigentes.',
            'Requiere validación previa desde el panel del sistema.',
        ];

        $estados = Status::cases();
        $cantidadBeneficios = 40;

        for ($i = 1; $i <= $cantidadBeneficios; $i++) {
            $beneficio = new Beneficio();

            $tituloBase = $titulosBeneficios[array_rand($titulosBeneficios)];
            $beneficio->setNombre($tituloBase . ' #' . $i);
            
            if($i>20){
                $creador = sprintf('%s.%s%d@%s', $slugNombre, $slugApellido, $i, $dominio);
            } else{
                $creador="admin@gmail.com";
            }

            $beneficio->setCreador($creador);

            $diasInicio = rand(-30, 15);
            $duracionDias = rand(15, 90);

            $fechaInicio = new \DateTime(sprintf('%+d days', $diasInicio));
            $fechaFin = $fechaInicio->modify(sprintf('+%d days', $duracionDias));

            $beneficio->setFechaInicio($fechaInicio);
            $beneficio->setFechaFin($fechaFin);

            $estado = $estados[($i - 1) % count($estados)];
            $beneficio->setEstado($estado);

            $beneficio->setDescripcion($descripciones[array_rand($descripciones)]);
            $beneficio->setImagen('images/default/beneficio/avatar-beneficio.png');

            $manager->persist($beneficio);

            $manager->flush();

            $this->addReference('beneficio_' . $i, $beneficio);
        }

        //productos

        $productosBase = [
            'Café de especialidad molido 250g',
            'Combo medialunas y café con leche',
            'Pase mensual musculación',
            'Cuaderno universitario tapa dura A4',
            'Resma papel obra 75g x 500 hojas',
            'Almuerzo ejecutivo del día',
            'Mouse inalámbrico ergonómico',
            'Teclado mecánico compacto',
            'Auriculares over-ear con cable',
            'Protector solar facial FPS 50',
            'Kit cuidado capilar hidratante',
            'Entrada general cine 2D',
            'Buzo algodón frizado unisex',
            'Botella térmica acero inoxidable 750ml',
            'Mochila urbana porta notebook 15.6"',
        ];

        $cantidadProductos = 40;

        $numerosBeneficio = range(1, $cantidadProductos);
        shuffle($numerosBeneficio);

        for ($i = 1; $i <= $cantidadProductos; $i++) {
            $producto = new Producto();

            $nombreBase = $productosBase[array_rand($productosBase)];
            $producto->setNombre($nombreBase . ' #' . $i);

            $precio = round(rand(1500, 85000) + (rand(0, 99) / 100), 2);
            $producto->setPrecio((string) $precio);

            $stockInicial = rand(10, 120);
            $stockActual = rand(0, $stockInicial);

            $producto->setStockInicial($stockInicial);
            $producto->setStockActual($stockActual);

            $idBeneficio = $numerosBeneficio[$i - 1];
            /** @var Beneficio $beneficio */
            $beneficio = $this->getReference('beneficio_' . $idBeneficio, Beneficio::class);

            $producto->setIdBeneficio($beneficio);

            $manager->persist($producto);

            $manager->flush();

            $this->addReference('producto_' . $i, $producto);
        }

        //ventas

        $cantidadVentas = 60;
        $cantidadUsuariosCargados = 40;

        for ($i = 1; $i <= $cantidadVentas; $i++) {
            $venta = new Venta();

            $cantidad = rand(1, 5);

            $precioUnitario = rand(2500, 45000) + (rand(0, 99) / 100);
            $monto = round($precioUnitario * $cantidad, 2);

            $venta->setMonto((string) $monto);
            $venta->setCantidad($cantidad);

            $diasAtras = rand(0, 60);
            $horasAtras = rand(0, 23);
            $minutosAtras = rand(0, 59);

            $fechaVenta = new \DateTime(
                sprintf('-%d days -%d hours -%d minutes', $diasAtras, $horasAtras, $minutosAtras)
            );
            $venta->setFechaVenta($fechaVenta);

            $idUsuarioAleatorio = rand(1, $cantidadUsuariosCargados);
            /** @var Usuario $usuario */
            $usuario = $this->getReference('usuario_' . $idUsuarioAleatorio, Usuario::class);

            $venta->setIdUsuario($usuario);

            $manager->persist($venta);

            $manager->flush();

            $this->addReference('venta_' . $i, $venta);
        }

        //detalle de ventas

        $cantidadDetalles = 60;
        $cantidadProductosCargados = 40;

        for ($i = 1; $i <= $cantidadDetalles; $i++) {
            $detalleVenta = new DetalleVenta();

            /** @var Venta $venta */
            $venta = $this->getReference('venta_' . $i, Venta::class);

            $idProductoAleatorio = rand(1, $cantidadProductosCargados);
            /** @var Producto $producto */
            $producto = $this->getReference('producto_' . $idProductoAleatorio, Producto::class);

            $detalleVenta->setIdVenta($venta);
            $detalleVenta->setIdProducto($producto);

            $pagado = (bool) rand(0, 1);

            $entregado = $pagado ? (bool) rand(0, 1) : false;

            $detalleVenta->setPagado($pagado);
            $detalleVenta->setEntregado($entregado);

            $manager->persist($detalleVenta);

            $manager->flush();

            $this->addReference('detalle_venta_' . $i, $detalleVenta);
        }

        //historiales

        $cantidadRegistros = 40;
        $cantidadUsuariosCargados = 40;
        $cantidadBeneficiosCargados = 40;

        $combinacionesUsadas = [];
        $creados = 0;
        $intentos = 0;
        $maxIntentos = $cantidadRegistros * 20;

        while ($creados < $cantidadRegistros && $intentos < $maxIntentos) {
            $intentos++;

            $idUsuario = rand(1, $cantidadUsuariosCargados);
            $idBeneficio = rand(1, $cantidadBeneficiosCargados);
            $clavePar = $idUsuario . '-' . $idBeneficio;

            if (isset($combinacionesUsadas[$clavePar])) {
                continue;
            }

            $combinacionesUsadas[$clavePar] = true;
            $creados++;

            /** @var Usuario $usuario */
            $usuario = $this->getReference('usuario_' . $idUsuario, Usuario::class);

            /** @var Beneficio $beneficio */
            $beneficio = $this->getReference('beneficio_' . $idBeneficio, Beneficio::class);

            $historial = new Historial();

            $historial->setIdUsuario($usuario);
            $historial->setIdBeneficio($beneficio);

            $diasAtras = rand(0, 90);
            $horasAtras = rand(0, 23);
            $minutosAtras = rand(0, 59);

            $fechaInscripto = new \DateTime(
                sprintf('-%d days -%d hours -%d minutes', $diasAtras, $horasAtras, $minutosAtras)
            );

            $historial->setFechaInscripto($fechaInscripto);

            $manager->persist($historial);

            $manager->flush();

            $this->addReference('historial_' . $creados, $historial);
        }
    }
}
