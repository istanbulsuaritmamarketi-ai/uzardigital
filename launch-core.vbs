Set WshShell = CreateObject("WScript.Shell")
WshShell.CurrentDirectory = "C:\yigit-core"
WshShell.Run "powershell.exe -ExecutionPolicy Bypass -WindowStyle Hidden -File ""C:\yigit-core\launch-core.ps1""", 0, False
