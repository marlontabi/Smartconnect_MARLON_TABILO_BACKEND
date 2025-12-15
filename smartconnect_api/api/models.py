from django.db import models


class Departamento(models.Model):
    id_departamento = models.AutoField(db_column="ID_DEPARTAMENTO", primary_key=True)
    numero = models.CharField(db_column="NUMERO", max_length=10)
    torre = models.CharField(db_column="TORRE", max_length=10)

    class Meta:
        managed = False      
        db_table = "DEPARTAMENTOS"

    def __str__(self):
        return f"{self.torre}{self.numero}"


class Usuario(models.Model):
    ESTADOS = [
        ("ACTIVO", "ACTIVO"),
        ("INACTIVO", "INACTIVO"),
        ("BLOQUEADO", "BLOQUEADO"),
    ]
    ROLES = [
        ("ADMIN", "ADMIN"),
        ("OPERADOR", "OPERADOR"),
    ]

    id_usuario = models.AutoField(db_column="ID_USUARIO", primary_key=True)
    nombre = models.CharField(db_column="NOMBRE", max_length=100)
    correo = models.EmailField(db_column="CORREO", max_length=150, unique=True)
    clave = models.CharField(db_column="CLAVE", max_length=255)
    departamento = models.ForeignKey(
        Departamento,
        models.CASCADE,
        db_column="ID_DEPARTAMENTO",
        null=True,
        blank=True,
        related_name="usuarios",
    )
    estado = models.CharField(
        db_column="ESTADO", max_length=10, choices=ESTADOS, default="ACTIVO"
    )
    rol = models.CharField(
        db_column="ROL", max_length=10, choices=ROLES, default="OPERADOR"
    )
    telefono = models.CharField(
        db_column="TELEFONO", max_length=20, null=True, blank=True
    )
    rut = models.CharField(db_column="RUT", max_length=12, null=True, blank=True)
    fecha_creacion = models.DateTimeField(db_column="FECHA_CREACION", auto_now_add=True)
    ultimo_acceso = models.DateTimeField(
        db_column="ULTIMO_ACCESO", null=True, blank=True
    )

    class Meta:
        managed = False          
        db_table = "USUARIOS"

    def __str__(self):
        return self.nombre


class Sensor(models.Model):
    ESTADOS = [
        ("ACTIVO", "ACTIVO"),
        ("INACTIVO", "INACTIVO"),
        ("BLOQUEADO", "BLOQUEADO"),
        ("PERDIDO", "PERDIDO"),
    ]
    TIPOS = [
        ("TARJETA", "TARJETA"),
        ("LLAVERO", "LLAVERO"),
    ]

    id_sensor = models.AutoField(db_column="ID_SENSOR", primary_key=True)
    codigo_sensor = models.CharField(
        db_column="CODIGO_SENSOR", max_length=64, unique=True
    )
    estado = models.CharField(
        db_column="ESTADO", max_length=10, choices=ESTADOS, default="ACTIVO"
    )
    departamento = models.ForeignKey(
        Departamento,
        models.SET_NULL,
        db_column="ID_DEPARTAMENTO",
        null=True,
        blank=True,
        related_name="sensores",
    )
    usuario = models.ForeignKey(
        Usuario,
        models.SET_NULL,
        db_column="ID_USUARIO",
        null=True,
        blank=True,
        related_name="sensores",
    )
    tipo = models.CharField(db_column="TIPO", max_length=10, choices=TIPOS)
    fecha_alta = models.DateTimeField(db_column="FECHA_ALTA", auto_now_add=True)
    fecha_baja = models.DateTimeField(
        db_column="FECHA_BAJA", null=True, blank=True
    )

    class Meta:
        managed = False
        db_table = "SENSORES"

    def __str__(self):
        return self.codigo_sensor


class Evento(models.Model):
    TIPOS = [
        ("ACCESO_VALIDO", "ACCESO_VALIDO"),
        ("ACCESO_RECHAZADO", "ACCESO_RECHAZADO"),
        ("APERTURA_MANUAL_APP", "APERTURA_MANUAL_APP"),
        ("CIERRE_MANUAL_APP", "CIERRE_MANUAL_APP"),
    ]
    RESULTADOS = [
        ("PERMITIDO", "PERMITIDO"),
        ("DENEGADO", "DENEGADO"),
    ]

    id_evento = models.BigAutoField(db_column="ID_EVENTO", primary_key=True)
    sensor = models.ForeignKey(
        Sensor,
        models.SET_NULL,
        db_column="ID_SENSOR",
        null=True,
        blank=True,
        related_name="eventos",
    )
    usuario = models.ForeignKey(
        Usuario,
        models.SET_NULL,
        db_column="ID_USUARIO",
        null=True,
        blank=True,
        related_name="eventos",
    )
    tipo_evento = models.CharField(
        db_column="TIPO_EVENTO", max_length=30, choices=TIPOS
    )
    fecha_hora = models.DateTimeField(db_column="FECHA_HORA", auto_now_add=True)
    resultado = models.CharField(
        db_column="RESULTADO", max_length=20, choices=RESULTADOS
    )

    class Meta:
        managed = False
        db_table = "EVENTOS_ACCESO"

    def __str__(self):
        return f"{self.tipo_evento} - {self.resultado}"


class Barrera(models.Model):
    ESTADOS = [
        ("ABIERTA", "ABIERTA"),
        ("CERRADA", "CERRADA"),
    ]

    id = models.AutoField(db_column="ID", primary_key=True)
    estado = models.CharField(db_column="ESTADO", max_length=20, choices=ESTADOS)
    ultima_actualizacion = models.DateTimeField(db_column="ULTIMA_ACTUALIZACION")

    class Meta:
        managed = False
        db_table = "BARRERA_ESTADO"

    def __str__(self):
        return self.estado
