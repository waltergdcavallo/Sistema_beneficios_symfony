<?php

namespace App\Controller\Users\Admin;

use App\Entity\Beneficio;
use App\Entity\Usuario;
use App\Enum\Status;
use App\Repository\BeneficioRepository;
use App\Service\PdfService;
use App\Service\ReporteBeneficioService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/reportes')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminReporteController extends AbstractController
{
    #[Route('/beneficios-activos', name: 'beneficio_reporte_admin', methods: ['GET'])]
    public function beneficiosActivos(ReporteBeneficioService $reporteService): Response
    {

        $beneficios = $reporteService->obtenerBeneficiosConMetricas($this->obtenerEmailUsuario());

        return $this->render('admin/reporte/beneficio-general.html.twig', [
            'beneficiosActivos' => $beneficios,
        ]);
    }

    #[Route('/beneficio/{id}/vendedores', name: 'beneficio_reporte_vendedor_admin', methods: ['GET'])]
    public function vendedoresPorBeneficio(
        Beneficio $beneficio,
        ReporteBeneficioService $reporteService
    ): Response {
        $this->validarPropiedadBeneficioActivo($beneficio);

        return $this->render('admin/reporte/beneficio_vendedores.html.twig', [
            'beneficio' => $beneficio,
            'vendedores' => $reporteService->obtenerVendedoresPorBeneficio($beneficio),
        ]);
    }

    #[Route('/pdf', name: 'admin_reporte_pdf', methods: ['GET'])]
    public function descargarPdf(
        Request $request,
        BeneficioRepository $beneficioRepository,
        ReporteBeneficioService $reporteService,
        PdfService $pdfService
    ): Response {
        $beneficioId = $request->query->getInt('beneficio_id');
        $tipo = (string) $request->query->get('tipo', 'general');

        $beneficio = $beneficioId > 0 ? $beneficioRepository->find($beneficioId) : null;
        if (!$beneficio instanceof Beneficio) {
            $this->addFlash('error', 'Seleccioná un beneficio activo válido.');
            return $this->redirectToRoute('admin_reporte_beneficios_activos');
        }

        $this->validarPropiedadBeneficio($beneficio);

        $fechaEmision = new \DateTimeImmutable('now');
        $metricas = $reporteService->calcularMetricasBeneficio($beneficio);
        $imagenDataUri = $this->resolverImagenDataUri($beneficio->getImagen());

        $baseData = [
            'beneficio' => $beneficio,
            'metricas' => $metricas,
            'fechaEmision' => $fechaEmision,
            'imagenDataUri' => $imagenDataUri,
        ];

        return match ($tipo) {
            'productos' => $pdfService->renderPdf(
                'admin/reporte/beneficio-productos.html.twig',
                $baseData + ['productos' => $reporteService->obtenerDetalleProductosBeneficio($beneficio)],
                sprintf('reporte-productos-beneficio-%d.pdf', $beneficio->getId()),
                download: true
            ),
            'vendedores' => $pdfService->renderPdf(
                'admin/reporte/beneficio-vendedores.html.twig',
                $baseData + ['vendedores' => $reporteService->obtenerVendedoresPorBeneficio($beneficio)],
                sprintf('reporte-vendedores-beneficio-%d.pdf', $beneficio->getId()),
                download: true
            ),
            default => $pdfService->renderPdf(
                'admin/reporte/beneficio-general.html.twig',
                $baseData,
                sprintf('reporte-general-beneficio-%d.pdf', $beneficio->getId()),
                download: true
            ),
        };
    }

    private function validarPropiedadBeneficio(Beneficio $beneficio): void
    {
        $email = $this->obtenerEmailUsuario();
        if (!str_contains((string) $beneficio->getCreador(), $email)) {
            throw $this->createAccessDeniedException('No tenés acceso a este beneficio.');
        }
    }

    private function obtenerEmailUsuario(): string
    {
        $usuario = $this->getUser();
        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        return $usuario->getUserIdentifier();
    }

    private function resolverImagenDataUri(?string $imagen): ?string
    {
        if (!$imagen) {
            return null;
        }

        $publicDir = (string) $this->getParameter('kernel.project_dir') . '/public';
        $candidatas = [
            $publicDir . '/' . ltrim($imagen, '/\\'),
            $publicDir . '/uploads/beneficios/' . basename($imagen),
            $publicDir . '/images/default/beneficio/avatar-beneficio.png',
        ];

        foreach ($candidatas as $ruta) {
            if (is_file($ruta)) {
                $mime = mime_content_type($ruta) ?: 'image/png';
                $contenido = base64_encode((string) file_get_contents($ruta));
                return sprintf('data:%s;base64,%s', $mime, $contenido);
            }
        }

        return null;
    }
}
