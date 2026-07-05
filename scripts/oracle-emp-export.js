const oracledb = require('oracledb');

async function main() {
  oracledb.initOracleClient({ libDir: process.env.ORACLE_CLIENT_LIB_DIR || '/opt/oracle/instantclient_23_8' });

  const connection = await oracledb.getConnection({
    user: process.env.ORACLE_USERNAME,
    password: process.env.ORACLE_PASSWORD,
    connectString: `${process.env.ORACLE_HOST}:${process.env.ORACLE_PORT}/${process.env.ORACLE_SERVICE_NAME}`,
  });

  try {
    const result = await connection.execute(
      `SELECT EMP_CODE, SALARY FROM EMP WHERE EMP_CODE IS NOT NULL AND SALARY IS NOT NULL`,
      [],
      { outFormat: oracledb.OUT_FORMAT_OBJECT }
    );
    process.stdout.write(JSON.stringify(result.rows));
  } finally {
    await connection.close();
  }
}

main().catch((err) => {
  process.stderr.write(err.message);
  process.exit(1);
});
