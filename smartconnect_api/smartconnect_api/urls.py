from django.contrib import admin
from django.urls import path, include
from rest_framework.routers import DefaultRouter
from rest_framework_simplejwt.views import TokenObtainPairView, TokenRefreshView
from api.views import (
    InfoView,
    DepartamentoViewSet,
    UsuarioViewSet,
    SensorViewSet,
    EventoViewSet,
    BarreraViewSet,
)

router = DefaultRouter()
router.register("departamentos", DepartamentoViewSet)
router.register("usuarios", UsuarioViewSet)
router.register("sensores", SensorViewSet)
router.register("eventos", EventoViewSet)
router.register("barrera", BarreraViewSet)

urlpatterns = [
    path("admin/", admin.site.urls),
    path("api/info/", InfoView.as_view()),
    path("api/token/", TokenObtainPairView.as_view()),
    path("api/token/refresh/", TokenRefreshView.as_view()),
    path("api/", include(router.urls)),
]

handler404 = "api.views.custom_404"
