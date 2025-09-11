# Permisos para la creación de páginas y módulos personalizados

El **CMS** tiene la capacidad de generar archivos dinámicamente, como páginas y módulos personalizados, dentro del directorio del proyecto.  
Para que el sistema pueda crear y modificar estos archivos correctamente, es necesario otorgar permisos de escritura al directorio del proyecto y todos sus subdirectorios.

En este caso, el directorio principal del proyecto es **`pos`**.

---

## Asignar propietario y permisos recomendados

Se recomienda que el directorio sea propiedad del usuario y grupo **`www-data`** (el que utiliza Apache/Nginx dentro del contenedor) y que los permisos permitan lectura, escritura y ejecución al propietario y grupo, pero no a otros usuarios.

```bash
sudo chown -R www-data:www-data pos
sudo chmod -R 775 pos
```

Esto asegura que el **servidor web (www-data)** tenga control completo sobre los archivos y pueda crear y modificar páginas o módulos personalizados dentro de `pos`.

---

## Asignar permisos más abiertos (777) ⚠️

En algunos casos de desarrollo o pruebas puede ser necesario otorgar permisos completos (lectura, escritura y ejecución) a todos los usuarios:

```bash
sudo chmod -R 777 pos
```

> ⚠️ **Advertencia**: No se recomienda usar `777` en entornos de producción, ya que representa un riesgo de seguridad. Solo úsalo temporalmente en entornos locales o de pruebas.

---

## Resumen de buenas prácticas

- En **desarrollo**: puedes usar `775` o, si es necesario, `777` temporalmente.  
- En **producción**: lo más seguro es mantener **propietario `www-data:www-data`** con permisos `775`.  