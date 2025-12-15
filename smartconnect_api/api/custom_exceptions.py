from rest_framework.views import exception_handler
from rest_framework.response import Response
from rest_framework import status

def custom_exception_handler(exc, context):
    response = exception_handler(exc, context)

    if response is not None:
        status_code = response.status_code

        mensajes = {
            status.HTTP_400_BAD_REQUEST: "Error de validación.",
            status.HTTP_401_UNAUTHORIZED: "No autenticado.",
            status.HTTP_403_FORBIDDEN: "Sin permisos para esta operación.",
            status.HTTP_404_NOT_FOUND: "Recurso no encontrado.",
        }

        response.data = {
            "error": True,
            "status_code": status_code,
            "message": mensajes.get(status_code, "Error en la solicitud."),
            "details": response.data,
        }
        return response

    return Response(
        {
            "error": True,
            "status_code": status.HTTP_500_INTERNAL_SERVER_ERROR,
            "message": "Error interno del servidor.",
            "details": {"detail": str(exc)},
        },
        status=status.HTTP_500_INTERNAL_SERVER_ERROR,
    )

