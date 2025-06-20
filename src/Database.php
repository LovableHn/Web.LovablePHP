<?php
// Conexión con DB2
class Database
{
    private string $host;
    private string $user;
    private string $password;

    public function __construct(string $host, string $user, string $password)
    {
        $this->host = $host;
        $this->user = $user;
        $this->password = $password;
    }

    public function getConnection()
    {
        $connIBM = odbc_connect($this->host, $this->user, $this->password);
        if (!$connIBM) {
            throw new Exception("FALLÓ CONEXIÓN con AS400: " . odbc_errormsg());
        }
        return $connIBM;
    }
}
?>
