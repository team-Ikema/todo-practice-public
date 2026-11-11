-- 学習用DBへの初回データ投入に使います。
-- 同じIDが存在する場合、そのレコードは上書きしません。
USE todo_practice;

INSERT IGNORE INTO tasks (id, title, is_done) VALUES
  (1, 'Gitの基本操作を復習する', 0),
  (2, 'プルリクエストを作る', 0),
  (3, 'チームでレビューする', 1);
