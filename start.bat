@echo off
echo 正在启动博客前端项目...
echo.
echo 如果这是第一次运行，请先执行 npm install 安装依赖
echo.
cd /d "%~dp0"
echo 当前目录: %CD%
echo.

if not exist "node_modules" (
    echo 正在安装依赖，请稍候...
    call npm install
    echo.
)

echo 启动开发服务器...
echo.
echo 服务器将在 http://localhost:3000 启动
echo 按 Ctrl+C 停止服务器
echo.

call npm run dev
pause
