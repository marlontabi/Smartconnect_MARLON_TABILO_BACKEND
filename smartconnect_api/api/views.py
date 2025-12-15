from django.http import JsonResponse
from rest_framework import viewsets, permissions
from rest_framework.views import APIView
from rest_framework.response import Response
from rest_framework.permissions import AllowAny
from .models import Departamento, Usuario, Sensor, Evento, Barrera
from .serializers import (
    DepartamentoSerializer,
    UsuarioSerializer,
    SensorSerializer,
    EventoSerializer,
    BarreraSerializer,
)
from .permissions import IsAdminOrReadOnly


class InfoView(APIView):
    permission_classes = [AllowAny]

    def get(self, request):
        data = {
            "autor": ["Marlon Tabilo"],
            "asignatura": "Programación Back End",
            "proyecto": "SmartConnect – Control de Accesos",
            "descripcion": (
                "API RESTful para administración de usuarios, sensores RFID, "
                "eventos de acceso y estado de barrera, integrada con sistemas IoT."
            ),
            "version": "1.0",
        }
        return Response(data)


class DepartamentoViewSet(viewsets.ModelViewSet):
    queryset = Departamento.objects.all()
    serializer_class = DepartamentoSerializer
    permission_classes = [IsAdminOrReadOnly]


class UsuarioViewSet(viewsets.ModelViewSet):
    queryset = Usuario.objects.all()
    serializer_class = UsuarioSerializer
    permission_classes = [IsAdminOrReadOnly]


class SensorViewSet(viewsets.ModelViewSet):
    queryset = Sensor.objects.all()
    serializer_class = SensorSerializer
    permission_classes = [IsAdminOrReadOnly]


class EventoViewSet(viewsets.ModelViewSet):
    queryset = Evento.objects.all().order_by("-fecha_hora")
    serializer_class = EventoSerializer
    permission_classes = [IsAdminOrReadOnly]


class BarreraViewSet(viewsets.ModelViewSet):
    queryset = Barrera.objects.all()
    serializer_class = BarreraSerializer
    permission_classes = [IsAdminOrReadOnly]


def custom_404(request, exception):
    return JsonResponse({"detail": "Ruta no encontrada"}, status=404)
