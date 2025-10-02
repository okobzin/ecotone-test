<?php declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251002132928 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
        CREATE TABLE IF NOT EXISTS event_streams (
            no BIGSERIAL,
            real_stream_name VARCHAR(150) NOT NULL,
            stream_name CHAR(41) NOT NULL,
            metadata JSONB,
            category VARCHAR(150),
            PRIMARY KEY (no),
            UNIQUE (stream_name)
        )
        SQL);
        $this->addSql('CREATE INDEX ON event_streams (category)');

        $this->addSql(<<<'SQL'
        CREATE TABLE IF NOT EXISTS projections (
            no BIGSERIAL,
            name VARCHAR(150) NOT NULL,
            position JSONB,
            state JSONB,
            status VARCHAR(28) NOT NULL,
            locked_until CHAR(26),
            PRIMARY KEY (no),
            UNIQUE (name)
        );
        SQL);

        $this->addSql(<<<'SQL'
        CREATE TABLE IF NOT EXISTS enqueue (
            id UUID NOT NULL,
            published_at BIGINT NOT NULL,
            body TEXT,
            headers TEXT,
            properties TEXT,
            redelivered BOOLEAN,
            queue VARCHAR(255) NOT NULL,
            priority SMALLINT,
            delayed_until BIGINT,
            time_to_live BIGINT,
            delivery_id UUID,
            redeliver_after BIGINT,
            PRIMARY KEY (id)
        )
        SQL);
        $this->addSql('CREATE INDEX ON enqueue (priority, published_at, queue, delivery_id, delayed_until, id)');
        $this->addSql('CREATE INDEX ON enqueue (redeliver_after, delivery_id)');
        $this->addSql('CREATE INDEX ON enqueue (time_to_live, delivery_id)');
        $this->addSql('CREATE INDEX ON enqueue (delivery_id)');

        $this->addSql(<<<'SQL'
        CREATE TABLE IF NOT EXISTS ecotone_error_messages (
            message_id VARCHAR(255) NOT NULL,
            failed_at TIMESTAMP(0) NOT NULL,
            payload TEXT NOT NULL,
            headers TEXT NOT NULL,
            PRIMARY KEY (message_id)
        )
        SQL);
        $this->addSql('CREATE INDEX ON ecotone_error_messages (failed_at)');

        $this->addSql(<<<'SQL'
        CREATE TABLE IF NOT EXISTS ecotone_deduplication (
            message_id VARCHAR(255) NOT NULL,
            consumer_endpoint_id VARCHAR(255) NOT NULL,
            routing_slip VARCHAR(255) NOT NULL,
            handled_at BIGINT NOT NULL,
            PRIMARY KEY (message_id, consumer_endpoint_id, routing_slip)
        )
        SQL);
        $this->addSql('CREATE INDEX ON ecotone_deduplication (handled_at)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE IF EXISTS ecotone_deduplication');
        $this->addSql('DROP TABLE IF EXISTS ecotone_error_messages');
        $this->addSql('DROP TABLE IF EXISTS enqueue');
        $this->addSql('DROP TABLE IF EXISTS projections');
        $this->addSql('DROP TABLE IF EXISTS event_streams');
    }
}
