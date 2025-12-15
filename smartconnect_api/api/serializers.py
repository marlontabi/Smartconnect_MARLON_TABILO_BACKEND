from rest_framework import serializers
from django.contrib.auth.models import User
from .models import Departamento, Usuario, Sensor, Evento, Barrera


class DepartamentoSerializer(serializers.ModelSerializer):
    class Meta:
        model = Departamento
        fields = "__all__"


class UsuarioSerializer(serializers.ModelSerializer):
    class Meta:
        model = Usuario
        fields = "__all__"


class SensorSerializer(serializers.ModelSerializer):
    class Meta:
        model = Sensor
        fields = "__all__"

    def validate_codigo_sensor(self, value):
        v = value.strip().upper()
        qs = Sensor.objects.all()
        if self.instance is not None:
            qs = qs.exclude(pk=self.instance.pk)
        if qs.filter(codigo_sensor=v).exists():
            raise serializers.ValidationError("Código de sensor ya registrado.")
        return v

    def validate_estado(self, value):
        estados_validos = {"ACTIVO", "INACTIVO", "BLOQUEADO", "PERDIDO"}
        if value not in estados_validos:
            raise serializers.ValidationError("Estado inválido.")
        return value


class EventoSerializer(serializers.ModelSerializer):
    class Meta:
        model = Evento
        fields = "__all__"


class BarreraSerializer(serializers.ModelSerializer):
    class Meta:
        model = Barrera
        fields = "__all__"


# Opcional, sólo si quieres exponer también los usuarios del auth de Django
class UserSerializer(serializers.ModelSerializer):
    class Meta:
        model = User
        fields = ["id", "username", "email", "is_staff"]
