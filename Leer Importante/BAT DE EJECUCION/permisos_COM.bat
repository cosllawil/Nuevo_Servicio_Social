:: Carpeta de trabajo
icacls "C:\ImpresionesPHP" /grant "nt authority\system":(OI)(CI)M /T
icacls "C:\ImpresionesPHP\tmp" /grant "nt authority\system":(OI)(CI)M /T

:: (Opcional pero recomendable) Identidad del AppPool, si Excel corre bajo IIS:
icacls "C:\ImpresionesPHP\tmp" /grant "IIS APPPOOL\DefaultAppPool":(OI)(CI)M /T

:: Temp del sistema (Excel escribe aquí al guardar)
icacls "C:\Windows\Temp" /grant "nt authority\system":(OI)(CI)M
